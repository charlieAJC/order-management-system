<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'shipment_number' => $this->shipment_number,
            'shipping_date'   => $this->shipping_date,
            'status'          => $this->status,
            'items'           => OrderItemResource::collection($this->items),
        ];
    }
}
