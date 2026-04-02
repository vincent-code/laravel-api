<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Базовый запрос с поддержкой пагинации.
 *
 * Предоставляет единый механизм получения параметра per_page
 * с ограничением минимального и максимального значения.
 *
 * Используется для всех index-запросов.
 */
abstract class BasePaginationRequest extends FormRequest
{
    /**
     * Количество элементов на странице по умолчанию.
     */
    protected const int DEFAULT_PER_PAGE = 15;

    /**
     * Минимально допустимое количество элементов на странице.
     */
    protected const int MIN_PER_PAGE = 1;

    /**
     * Максимально допустимое количество элементов на странице.
     */
    protected const int MAX_PER_PAGE = 100;

    /**
     * Получает количество элементов на странице.
     *
     * Ограничивает минимальное и максимальное значение параметра per_page.
     * Если параметр per_page не передан, возвращается значение по умолчанию.
     *
     * @return int
     */
    public function perPage(): int
    {
        $value = (int) $this->input('per_page', static::DEFAULT_PER_PAGE);

        return max(static::MIN_PER_PAGE, min($value, static::MAX_PER_PAGE));
    }
}
