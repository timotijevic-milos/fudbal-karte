<?php

namespace Database\Factories;

use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

class SectorFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'name' => fake()->randomElement(['Sever', 'Jug', 'Istok', 'Zapad', 'VIP']),
            'capacity' => fake()->numberBetween(50, 500),
            'price' => fake()->randomElement([800, 1200, 1500, 2500, 5000]),
        ];
    }
}
