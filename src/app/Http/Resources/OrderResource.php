<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'channel'           => [
                'id'   => $this->channel->id,
                'name' => $this->channel->name,
                'code' => $this->channel->code,
            ],
            'order_number'      => $this->order_number,
            'order_date'        => $this->order_date,
            'recipient_name'    => $this->recipient_name,
            'recipient_phone'   => $this->recipient_phone,
            'recipient_address' => $this->recipient_address,
            'channel_data'      => $this->channel_data,
            'shipments'         => ShipmentResource::collection($this->shipments),
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}
