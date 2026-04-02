<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $customers = Customer::all();

        foreach ($customers as $customer) {
            $orders = Order::factory(rand(2, 4))
                ->create([
                    'customer_id' => $customer->id,
                ]);

            foreach ($orders as $order) {
                $total = 0;

                $itemsCount = rand(1, min(5, $products->count()));
                $selectedProducts = $products->shuffle()->take($itemsCount);

                foreach ($selectedProducts as $product) {
                    $quantity = rand(1, 3);

                    $unitPrice = $product->price;
                    $totalPrice = $unitPrice * $quantity;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $totalPrice,
                    ]);

                    $total += $totalPrice;
                }

                $order->update([
                    'total_amount' => $total,
                ]);
            }
        }
    }
}
