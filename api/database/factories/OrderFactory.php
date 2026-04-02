<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\OrderStatus;

/**
 * @extends Factory<Order>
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
        $status = $this->faker->randomElement(OrderStatus::cases());

        return [
            'customer_id' => null, // зададим в сидере
            'status' => $status->value,
            'total_amount' => 0,
            'confirmed_at' => $status !== OrderStatus::New ? now() : null,
            'shipped_at' => in_array($status, [
                OrderStatus::Shipped,
                OrderStatus::Completed
            ]) ? now() : null,
        ];
    }
}
