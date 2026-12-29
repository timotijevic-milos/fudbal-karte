<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Sector;
use App\Models\Ticket;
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
            'code' => 'FK-'.fake()->unique()->regexify('[A-Z0-9]{8}'),
            'price' => 1500,
            'status' => Ticket::STATUS_REZERVISANA,
            'used_at' => null,
        ];
    }

    /**
     * Placena karta.
     */
    public function paid(): static
    {
        return $this->state(fn () => ['status' => Ticket::STATUS_PLACENA]);
    }
}
