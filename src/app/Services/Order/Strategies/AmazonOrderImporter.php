<?php
namespace App\Services\Order\Strategies;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AmazonOrderImporter implements OrderImportStrategy
{
    public function import(array $data): void
    {
        DB::transaction(function () use ($data) {
            foreach ($data as $order) {
                $newOrder = Order::create([
                    'channel_id'        => 2,
                    'order_number'      => $order['order_number'],
                    'order_date'        => Carbon::parse($order['order_date']),
                    'recipient_name'    => $order['recipient']['name'],
                    'recipient_phone'   => $order['recipient']['phone'],
                    'recipient_address' => $order['recipient']['address'],
                    'channel_data'      => [
                        'shipping_date' => $order['shipping_date'] ?? null,
                        'buyer_email'   => $order['buyer_email'] ?? null,
                    ],
                ]);

                foreach ($order['shipments'] as $shipment) {
                    $newShipment = $newOrder->shipments()->create([
                        'shipment_number' => $shipment['shipment_number'],
                        'status'          => $shipment['status'],
                        'shipping_date'   => $order['shipping_date'] ?? null,
                    ]);

                    foreach ($shipment['items'] as $item) {
                        $newShipment->items()->create($item);
                    }
                }
            }
        });
    }
}
