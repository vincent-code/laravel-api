<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'status',
        'total_amount',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'shipped_at' => 'datetime',
        ];
    }

    /**
     * Клиент, оформивший заказ.
     *
     * Один заказ принадлежит одному клиенту.
     *
     * @return BelongsTo<Customer>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Позиции заказа.
     *
     * Один заказ может содержать множество позиций.
     *
     * @return HasMany<OrderItem>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Применяет фильтры к запросу заказов.
     *
     * Поддерживает фильтры:
     * - status — по статусу заказа
     * - customer_id — по id клиента
     *
     * Поиск по дате подтверждения заказа:
     * - date_from — дата подтверждения заказа позже date_from
     * - date_to — дата подтверждения заказа раньше date_to
     *
     * @param Builder<Order> $query
     * @param array<string, mixed> $filters
     * @return Builder<Order>
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, fn ($q, $status) =>
                $q->where('status', $status)
            )
            ->when($filters['customer_id'] ?? null, fn ($q, $customerId) =>
                $q->where('customer_id', $customerId)
            )
            ->when($filters['date_from'] ?? null, fn ($q, $dateFrom) =>
                $q->whereDate('confirmed_at', '>=', $dateFrom)
            )
            ->when($filters['date_to'] ?? null, fn ($q, $dateTo) =>
                $q->whereDate('confirmed_at', '<=', $dateTo)
            );
    }
}
