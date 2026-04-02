<?php

namespace App\Http\Requests\Api\V1;

use App\DTO\UpdateOrderStatusData;
use App\Enums\OrderStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * Запрос на изменение статуса заказа.
 */
class UpdateOrderStatusRequest extends FormRequest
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
     * Правила валидации входных данных для обновления статуса заказа.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(OrderStatus::class)],
        ];
    }

    /**
     * Получает статус заказа как enum.
     *
     * Преобразует входное значение в OrderStatus.
     *
     * @return OrderStatus
     */
    public function status(): OrderStatus
    {
        return OrderStatus::from($this->input('status'));
    }

    /**
     * Преобразовывает валидированные данные в DTO.
     *
     * @param int $orderId
     * @return UpdateOrderStatusData
     */
    public function toDto(int $orderId): UpdateOrderStatusData
    {
        return UpdateOrderStatusData::fromRequest($this->safe(), $orderId);
    }
}
