<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Sector;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'sector_id' => Sector::factory(),
            'code' => fake()->regexify('[A-Za-z0-9]{20}'),
            'price' => fake()->randomFloat(2, 0, 999999.99),
            'status' => fake()->regexify('[A-Za-z0-9]{20}'),
            'used_at' => fake()->dateTime(),
        ];
    }
}
