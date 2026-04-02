<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    /**
     * Преобразует элемент заказа в API-ответ.
     *
     * Представляет одну позицию в заказе.
     * Включает связанную модель продукта, загружается без N+1
     *
     * Связь отдается только если была заранее загружена (whenLoaded).
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price,
            'total_price' => $this->total_price,

            'product' => ProductResource::make(
                $this->whenLoaded('product')
            ),
        ];
    }
}
