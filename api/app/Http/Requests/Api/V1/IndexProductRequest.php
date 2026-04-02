<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Запрос на получение списка продуктов.
 */
class IndexProductRequest extends BasePaginationRequest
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
     * Правила валидации входных данных для получения списка продуктов.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => ['sometimes', 'string', 'max:255'],
            'search' => ['sometimes', 'string', 'max:255'],

            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }

    /**
     * Получает категорию продукта.
     *
     * @return string|null
     */
    public function category(): ?string
    {
        return $this->input('category');
    }

    /**
     * Получить строку поиска.
     *
     * Используется для поиска по текстовым полям (name, sku) с частичным совпадением
     *
     * @return string|null
     */
    public function search(): ?string
    {
        return $this->input('search');
    }
}
