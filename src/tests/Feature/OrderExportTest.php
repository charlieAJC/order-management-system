<?php
namespace Tests\Feature;

use App\Models\Channel;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $channel = Channel::factory()->create(['name' => 'MOMO']);
        Order::factory()->hasShipments(2)->create(['channel_id' => $channel->id]);
    }

    public function test_export_orders_as_csv()
    {
        $response = $this->get('/api/orders/export?format=csv');
        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_export_orders_as_json()
    {
        $response = $this->get('/api/orders/export?format=json');
        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'application/json');
    }
}
