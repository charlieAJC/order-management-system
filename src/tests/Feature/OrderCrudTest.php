<?php
namespace Tests\Feature;

use App\Models\Channel;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCrudTest extends TestCase
{
    use RefreshDatabase;

    protected int $channelId;

    protected function setUp(): void
    {
        parent::setUp();
        $channel         = Channel::factory()->create(['name' => 'MOMO', 'code' => 'momo']);
        $this->channelId = $channel->id;
    }

    public function test_create_order_with_shipments_and_items()
    {
        $payload = [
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
        ];

        $response = $this->postJson('/api/orders', $payload);
        $response->assertStatus(201)->assertJsonFragment(['order_number' => 'ORD123']);

        $this->assertDatabaseHas('orders', ['order_number' => 'ORD123']);
        $this->assertDatabaseHas('shipments', ['shipment_number' => 'SHP001']);
        $this->assertDatabaseHas('order_items', ['sku' => 'SKU001']);
    }

    public function test_get_list_orders_with_pagination()
    {
        Order::factory()->count(5)->create(['channel_id' => $this->channelId]);
        $response = $this->getJson('/api/orders');
        $response->assertStatus(200)->assertJsonStructure(['data', 'meta']);
    }

    public function test_get_single_order_with_shipments_and_items()
    {
        // hasShipments -> eloquent factories' magic methods
        // https://laravel.com/docs/12.x/eloquent-factories#has-many-relationships-using-magic-methods
        $order = Order::factory()
            ->hasShipments(1, [
                'shipment_number' => 'SHP001',
                'status'          => 'pending',
            ])
            ->create(['channel_id' => $this->channelId, 'order_number' => 'ORD123']);

        $response = $this->getJson("/api/orders/{$order->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['order_number' => 'ORD123'])
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'order_number',
                    'shipments' => [
                        '*' => [
                            'shipment_number',
                            'status',
                            'items' => [
                                '*' => [
                                    'product_name',
                                    'sku',
                                    'quantity',
                                    'unit_price',
                                ],
                            ],
                        ],
                    ],
                ],
            ]);
    }

    public function test_update_order_and_shipments()
    {
        $order = Order::factory()
            ->hasShipments(1, [
                'shipment_number' => 'SHP001',
                'status'          => 'pending',
            ])
            ->create(['channel_id' => $this->channelId, 'order_number' => 'ORD123']);

        $payload = [
            'channel_id'   => $this->channelId,
            'order_number' => 'ORD123-UPDATED',
            'order_date'   => now()->toDateString(),
            'recipient'    => [
                'name'    => 'Jane Smith',
                'phone'   => '666-1234',
                'address' => '456 Amazon Road',
            ],
            'shipments'    => [
                [
                    'shipment_number' => 'SHP001',
                    'status'          => 'shipped',
                    'items'           => [
                        [
                            'product_name' => 'Updated Product',
                            'sku'          => 'SKU002',
                            'quantity'     => 1,
                            'unit_price'   => 200,
                        ],
                    ],
                ],
            ],
        ];

        $response = $this->putJson("/api/orders/{$order->id}", $payload);
        $response->assertStatus(200)
            ->assertJsonFragment(['order_number' => 'ORD123-UPDATED']);

        $this->assertDatabaseHas('orders', ['recipient_name' => 'Jane Smith']);
        $this->assertDatabaseHas('shipments', ['status' => 'shipped']);
        $this->assertDatabaseHas('order_items', ['sku' => 'SKU002']);
    }

    public function test_soft_delete_order()
    {
        $order = Order::factory()->create(['channel_id' => $this->channelId]);

        $response = $this->deleteJson("/api/orders/{$order->id}");
        $response->assertStatus(204);

        $this->assertSoftDeleted('orders', ['id' => $order->id]);
    }

    public function test_delete_nonexistent_order_returns_404()
    {
        $response = $this->deleteJson("/api/orders/99999");
        $response->assertStatus(404);
    }

}
