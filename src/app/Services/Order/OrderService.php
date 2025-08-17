<?php
namespace App\Services\Order;

use App\Http\Requests\OrderFilterRequest;
use App\Models\Order;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    protected $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function getOrders(OrderFilterRequest $request)
    {
        return $this->orderRepository->getOrders($request);
    }

    public function getOrderByid(int $id)
    {
        return $this->orderRepository->getOrderByid($id);
    }

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'channel_id'        => $data['channel_id'],
                'order_number'      => $data['order_number'],
                'order_date'        => $data['order_date'],
                'recipient_name'    => $data['recipient']['name'],
                'recipient_phone'   => $data['recipient']['phone'],
                'recipient_address' => $data['recipient']['address'],
                'channel_data'      => [],
            ]);

            foreach ($data['shipments'] as $shipment) {
                $newShipment = $order->shipments()->create([
                    'shipment_number' => $shipment['shipment_number'],
                    'shipping_date'   => $shipment['shipping_date'] ?? null,
                    'status'          => $shipment['status'],
                ]);

                foreach ($shipment['items'] as $item) {
                    $newShipment->items()->create($item);
                }
            }

            return $order;
        });
    }

    public function updateOrder(int $id, array $data): Order
    {
        return DB::transaction(function () use ($id, $data) {
            $order = Order::findOrFail($id);

            $order->update([
                'channel_id'        => $data['channel_id'],
                'order_number'      => $data['order_number'],
                'order_date'        => $data['order_date'],
                'recipient_name'    => $data['recipient']['name'],
                'recipient_phone'   => $data['recipient']['phone'],
                'recipient_address' => $data['recipient']['address'],
            ]);

            // 刪除原有 shipments 與 items
            foreach ($order->shipments as $shipment) {
                $shipment->items()->delete();
            }
            $order->shipments()->delete();

            // 重建
            foreach ($data['shipments'] as $shipment) {
                $newShipment = $order->shipments()->create([
                    'shipment_number' => $shipment['shipment_number'],
                    'shipping_date'   => $shipment['shipping_date'] ?? null,
                    'status'          => $shipment['status'],
                ]);

                foreach ($shipment['items'] as $item) {
                    $newShipment->items()->create($item);
                }
            }

            return $order->refresh();
        });
    }

    public function deleteOrderByid(int $id)
    {
        $this->orderRepository->deleteOrderByid($id);
    }

    public function exportOrder(OrderFilterRequest $request)
    {
        $startTime = microtime(true);
        Log::info("===== Order Export Started =====");

        $query = $this->orderRepository->getOrders($request, false, true);

        $format = $request->get('format', 'json');
        if ($format === 'csv') {
            $filename = 'orders_export_' . now()->format('Ymd_His') . '.csv';
            $headers  = [
                'Content-Type'        => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
        } else {
            $filename = 'orders_export_' . now()->format('Ymd_His') . '.json';
            $headers  = [
                'Content-Type'        => 'application/json',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
        }

        $callback = function () use ($query, $format, $startTime) {
            $handle = fopen('php://output', 'w');

            if ($format === 'csv') {
                fputcsv($handle, [
                    'Order Number', 'Channel', 'Order Date',
                    'Recipient Name', 'Shipment Number', 'Shipment Status',
                    'Product Name', 'SKU', 'Quantity', 'Unit Price',
                ]);
            } else {
                fwrite($handle, '[');
            }

            $isFirst = true;

            $query->with(['channel', 'shipments.items'])
                ->chunk(500, function ($orders, $chunkIndex) use ($handle, $format, &$isFirst) {
                    foreach ($orders as $order) {
                        foreach ($order->shipments as $shipment) {
                            foreach ($shipment->items as $item) {
                                if ($format === 'csv') {
                                    fputcsv($handle, [
                                        $order->order_number,
                                        $order->channel->name,
                                        $order->order_date,
                                        $order->recipient_name,
                                        $shipment->shipment_number,
                                        $shipment->status,
                                        $item->product_name,
                                        $item->sku,
                                        $item->quantity,
                                        $item->unit_price,
                                    ]);
                                } else {
                                    if (! $isFirst) {
                                        fwrite($handle, ',');
                                    }
                                    fwrite($handle, json_encode([
                                        'order_number'    => $order->order_number,
                                        'channel'         => $order->channel->name,
                                        'order_date'      => $order->order_date,
                                        'recipient_name'  => $order->recipient_name,
                                        'shipment_number' => $shipment->shipment_number,
                                        'shipment_status' => $shipment->status,
                                        'product_name'    => $item->product_name,
                                        'sku'             => $item->sku,
                                        'quantity'        => $item->quantity,
                                        'unit_price'      => $item->unit_price,
                                    ]));
                                    $isFirst = false;
                                }
                            }
                        }
                    }
                    Log::info(
                        "Chunk {$chunkIndex} done. Memory: " . round(memory_get_usage(true) / 1024 / 1024, 2) . " MB"
                    );
                });

            if ($format === 'json') {
                fwrite($handle, ']');
            }

            fclose($handle);

            $endTime    = microtime(true);
            $totalTime  = round($endTime - $startTime, 2);
            $peakMemory = round(memory_get_peak_usage(true) / 1024 / 1024, 2);
            Log::info("===== Order Export Finished =====");
            Log::info("Total time: {$totalTime} seconds");
            Log::info("Peak memory: {$peakMemory} MB");
        };
        return [$callback, $headers];
    }
}
