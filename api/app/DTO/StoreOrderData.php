<?php

namespace App\DTO;

use Illuminate\Support\ValidatedInput;

/**
 * DTO для создания заказа.
 *
 * Передается в сервисный слой (OrderService)
 */
class StoreOrderData
{
    public function __construct(
        public int $customerId,
        public array $items,
    ) {
    }

    /**
     * Создает DTO из валидированных данных запроса.
     *
     * Преобразует массив items в массив DTO (OrderItemData).
     *
     * @param ValidatedInput $data
     * @return self
     */
    public static function fromRequest(ValidatedInput $data): self
    {
        return new self(
            customerId: $data->customer_id,
            items: array_map(
                fn ($item) => OrderItemData::fromRequest($item),
                $data->items
            ),
        );
    }
}
