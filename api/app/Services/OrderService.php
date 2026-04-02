<?php
namespace App\Services;

use App\DTO\StoreOrderData;
use App\DTO\UpdateOrderStatusData;
use App\Enums\OrderStatus;
use App\Events\OrderConfirmed;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Сервис работы с заказами.
 */
class OrderService
{
    /**
     * Создает заказ с позициями и списывает остатки товаров.
     *
     * Выполняется в транзакции:
     * - блокирует строки продуктов (lockForUpdate)
     * - проверяет доступность на складе
     * - создает заказ и позиции
     * - уменьшает остатки
     * - рассчитывает итоговую сумму
     *
     * @param StoreOrderData $data
     * @return Order
     * @throws ValidationException если недостаточно товара
     */
    public function create(StoreOrderData $data): Order
    {
        return DB::transaction(function () use ($data) {

            // Забираем продукты с блокировкой
            $productIds = collect($data->items)->map->productId;

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate() // защита от race condition
                ->get()
                ->keyBy('id');

            // Проверка остатков
            foreach ($data->items as $item) {
                $product = $products[$item->productId];

                if ($product->stock_quantity < $item->quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Недостаточно товара {$product->name} на складе",
                    ]);
                }
            }

            // Создание заказа
            $order = Order::create([
                'customer_id' => $data->customerId,
                'status' => OrderStatus::New->value,
                'total_amount' => 0,
            ]);

            $total = 0;

            // Создание items + списание stock
            foreach ($data->items as $item) {
                $product = $products[$item->productId];
                $quantity = $item->quantity;

                $unitPrice = $product->price;
                $totalPrice = $unitPrice * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                // списание
                $product->decrement('stock_quantity', $quantity);

                $total += $totalPrice;
            }

            // Обновляем сумму
            $order->update([
                'total_amount' => $total,
            ]);

            return $order;
        });
    }

    /**
     * Изменяет статус заказа с учетом допустимых переходов.
     *
     * Проверяет:
     * - допустимость перехода статуса (state machine)
     *
     * Побочные эффекты:
     * - устанавливает временные метки (confirmed_at, shipped_at)
     * - генерирует событие при подтверждении заказа
     *
     * @param UpdateOrderStatusData $data
     * @return Order
     * @throws ValidationException если переход статуса запрещен
     */
    public function changeStatus(UpdateOrderStatusData $data): Order
    {
        $order = Order::findOrFail($data->orderId);

        $current = OrderStatus::from($order->status);

        if (!$this->canTransition($current, $data->status)) {
            throw ValidationException::withMessages([
                'status' => "Нельзя изменить статус с {$current->value} на {$data->status->value}",
            ]);
        }

        $order->status = $data->status->value;

        // побочные эффекты (timestamps)
        match ($data->status) {
            OrderStatus::Confirmed => $order->confirmed_at = now(),
            OrderStatus::Shipped => $order->shipped_at = now(),
            default => null,
        };

        $order->save();

        if ($data->status === OrderStatus::Confirmed) {
            event(new OrderConfirmed($order));
        }

        return $order->refresh();
    }

    /**
     * Проверяет допустимость перехода статуса заказа.
     *
     * @param OrderStatus $from
     * @param OrderStatus $to
     * @return bool
     */
    private function canTransition(OrderStatus $from, OrderStatus $to): bool
    {
        return match ($from) {
            OrderStatus::New => in_array($to, [
                OrderStatus::Confirmed,
                OrderStatus::Cancelled,
            ]),
            OrderStatus::Confirmed => in_array($to, [
                OrderStatus::Processing,
                OrderStatus::Cancelled,
            ]),
            OrderStatus::Processing => $to === OrderStatus::Shipped,
            OrderStatus::Shipped => $to === OrderStatus::Completed,
            OrderStatus::Completed => false,
            OrderStatus::Cancelled => false,
        };
    }
}
