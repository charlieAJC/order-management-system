<?php
namespace Database\Factories;

use App\Models\Channel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'channel_id'        => Channel::factory(),
            'order_number'      => strtoupper($this->faker->bothify('ORD###??')),
            'order_date'        => $this->faker->date(),
            'recipient_name'    => $this->faker->name,
            'recipient_phone'   => $this->faker->phoneNumber,
            'recipient_address' => $this->faker->address,
            'channel_data'      => [],
        ];
    }
}
