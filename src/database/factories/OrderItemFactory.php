<?php
namespace Database\Factories;

use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shipment_id'  => Shipment::factory(),
            'product_name' => $this->faker->word,
            'sku'          => strtoupper($this->faker->bothify('SKU###??')),
            'quantity'     => $this->faker->numberBetween(1, 10),
            'unit_price'   => $this->faker->randomFloat(2, 10, 500),
        ];
    }
}
