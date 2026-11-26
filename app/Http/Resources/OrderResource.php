<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code ?? $this->order_number,
            'status' => $this->status,
            'recipient_name' => $this->recipient_name,
            'phone' => $this->phone,
            'address' => $this->address ?? $this->shipping_address,
            'shipping' => [
                'courier' => $this->shipping_courier ?? $this->shippingService?->courier,
                'service' => $this->shipping_service ?? $this->shippingService?->service,
                'eta' => $this->shipping_eta ?? $this->shippingService?->eta,
                'cost' => (float) $this->shipping_cost,
            ],
            'subtotal' => (float) $this->subtotal,
            'grand_total' => (float) $this->grand_total,
            'ordered_at' => ($this->ordered_at ?? $this->created_at)?->toISOString(),
            'validated_at' => $this->validated_at?->toISOString(),
            'customer' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}