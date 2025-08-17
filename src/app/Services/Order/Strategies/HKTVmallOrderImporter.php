<?php
namespace App\Services\Order\Strategies;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HKTVmallOrderImporter implements OrderImportStrategy
{
    public function import(array $data): void
    {
        DB::transaction(function () use ($data) {
            foreach ($data as $order) {
                $newOrder = Order::create([
                    'channel_id'        => 3,
                    'order_number'      => $order['order_number'],
                    'order_date'        => Carbon::parse($order['order_date']),
                    'recipient_name'    => $order['recipient']['name'],
                    'recipient_phone'   => $order['recipient']['phone'],
                    'recipient_address' => $order['recipient']['address'],
                    'channel_data'      => [
                        'member_id' => $order['member_id'] ?? null,
                        'note'      => $order['note'] ?? null,
                    ],
                ]);

                foreach ($order['shipments'] as $shipment) {
                    $newShipment = $newOrder->shipments()->create([
                        'shipment_number' => $shipment['shipment_number'],
                        'status'          => $shipment['status'],
                    ]);

                    foreach ($shipment['items'] as $item) {
                        $newShipment->items()->create($item);
                    }
                }
            }
        });
    }
}
