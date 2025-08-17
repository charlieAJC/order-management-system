<?php
namespace Tests\Unit;

use App\Models\Channel;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use App\Services\Order\Strategies\MomoOrderImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MomoOrderImporterTest extends TestCase
{
    use RefreshDatabase;

    protected int $channelId;

    protected function setUp(): void
    {
        parent::setUp();
        $channel         = Channel::factory()->create(['name' => 'MOMO', 'code' => 'momo']);
        $this->channelId = $channel->id;
    }

    public function test_import_momo_orders()
    {
        $payload = [
            [
                'channel_id'   => $this->channelId,
                'order_number' => 'ORD123',
                'order_date'   => now()->toDateString(),
                'recipient'    => [
                    'name'    => 'John Doe',
                    'phone'   => '555-1234',
                    'address' => '123 Amazon Road',
                ],
                'shipments'    => [
                    [
                        'shipment_number' => 'SHP001',
                        'status'          => 'pending',
                        'items'           => [
                            [
                                'product_name' => 'Test Product',
                                'sku'          => 'SKU001',
                                'quantity'     => 2,
                                'unit_price'   => 100,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $importer = new MomoOrderImporter();
        $importer->import($payload);

        $orderCount    = Order::count();
        $shipmentCount = Shipment::count();
        $itemCount     = OrderItem::count();

        $this->assertEquals($orderCount, 1);
        $this->assertEquals($shipmentCount, 1);
        $this->assertEquals($itemCount, 1);
    }
}
