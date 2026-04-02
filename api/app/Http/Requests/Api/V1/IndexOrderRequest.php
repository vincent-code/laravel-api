<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Запрос на получение списка заказов.
 */
class IndexOrderRequest extends BasePaginationRequest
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
     * Правила валидации входных данных для получения списка заказов.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['sometimes', 'in:new,confirmed,processing,shipped,completed,cancelled'],
            'customer_id' => ['sometimes', 'integer', 'exists:customers,id'],

            'date_from' => ['sometimes', 'date'],
            'date_to' => ['sometimes', 'date', 'after_or_equal:date_from'],

            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }

    /**
     * Получает массив фильтров.
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        return $this->only([
            'status',
            'customer_id',
            'date_from',
            'date_to',
        ]);
    }
}
