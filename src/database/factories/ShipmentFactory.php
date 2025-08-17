<?php
namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipment>
 */
class ShipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id'        => Order::factory(),
            'shipment_number' => strtoupper($this->faker->bothify('SHP###??')),
            'shipping_date'   => $this->faker->date(),
            'status'          => $this->faker->randomElement(['pending', 'shipped', 'cancelled']),
        ];
    }
}
