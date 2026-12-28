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
            'name' => fake()->name(),
            'capacity' => fake()->randomNumber(),
            'price' => fake()->randomFloat(2, 0, 999999.99),
        ];
    }
}
