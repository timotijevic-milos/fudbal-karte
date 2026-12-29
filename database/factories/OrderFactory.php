<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => Order::STATUS_KREIRANA,
            'paid_at' => null,
        ];
    }

    /**
     * Placena porudzbina.
     */
    public function paid(): static
    {
        return $this->state(fn () => [
            'status' => Order::STATUS_PLACENA,
            'paid_at' => now(),
        ]);
    }
}
