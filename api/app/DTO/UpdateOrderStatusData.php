<?php

namespace App\DTO;

use App\Enums\OrderStatus;
use Illuminate\Support\ValidatedInput;

/**
 * DTO для изменения статуса заказа.
 *
 * Передается в сервисный слой (OrderService)
 */
class UpdateOrderStatusData
{
    public function __construct(
        public int $orderId,
        public OrderStatus $status,
    ) {
    }

    /**
     * Создает DTO из валидированных данных запроса.
     *
     * @param ValidatedInput $data
     * @param int $orderId
     * @return self
     */
    public static function fromRequest(ValidatedInput $data, int $orderId): self
    {
        return new self(
            orderId: $orderId,
            status: OrderStatus::from($data->status),
        );
    }
}
