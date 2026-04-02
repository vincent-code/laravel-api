<?php

namespace App\Http\Resources\Api\V1;

use App\Http\Resources\Api\V1\CustomerResource;
use App\Http\Resources\Api\V1\OrderItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Преобразует модель заказа в API-ответ.
     *
     * Включает связанные модели (загружаются без N+1):
     * - клиента, который оформил заказ
     * - элементов заказа
     *
     * Связи отдаются только если были заранее загружены (whenLoaded).
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'total_amount' => $this->total_amount,
            'confirmed_at' => $this->confirmed_at,
            'shipped_at' => $this->shipped_at,

            'customer' => CustomerResource::make(
                $this->whenLoaded('customer')
            ),
            'items' => OrderItemResource::collection(
                $this->whenLoaded('items')
            ),
        ];
    }
}
