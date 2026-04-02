<?php

namespace App\Http\Requests\Api\V1;

use App\DTO\StoreOrderData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на создание заказа.
 */
class StoreOrderRequest extends FormRequest
{
    /**
     * Определяет, имеет ли пользователь право выполнить запрос.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации входных данных для создания заказа.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Получает список позиций заказа.
     *
     * @return array<int, array{product_id:int, quantity:int}>
     */
    public function items(): array
    {
        return $this->input('items', []);
    }

    /**
     * Получает идентификатор клиента.
     *
     * @return int
     */
    public function customerId(): int
    {
        return $this->input('customer_id');
    }

    /**
     * Преобразовывает валидированные данные в DTO.
     *
     * @return StoreOrderData
     */
    public function toDto(): StoreOrderData
    {
        return StoreOrderData::fromRequest($this->safe());
    }
}
