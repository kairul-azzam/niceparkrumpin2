<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Data default untuk pesanan baru.
     */
    public function definition(): array
    {
        return [
            'user_id'     => User::factory()->customer(),
            'visit_date'  => fake()->dateTimeBetween('+1 days', '+3 months')->format('Y-m-d'),
            'total_price' => fake()->numberBetween(50000, 500000),
            'status'      => Order::STATUS_PENDING,
        ];
    }

    /**
     * State untuk pesanan yang sudah lunas.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Order::STATUS_PAID,
        ]);
    }

    /**
     * State untuk pesanan yang dibatalkan.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Order::STATUS_CANCELLED,
        ]);
    }
}
