<?php

namespace App\DTO;

/**
 * DTO позиции заказа.
 *
 * Используется внутри StoreOrderData.
 */
class OrderItemData
{
    public function __construct(
        public int $productId,
        public int $quantity,
    ) {}

    /**
     * Создает DTO позиции заказа из валидированных данных запроса.
     *
     * @param array $data
     * @return self
     */
    public static function fromRequest(array $data): self
    {
        return new self(
            productId: $data['product_id'],
            quantity: $data['quantity'],
        );
    }
}
