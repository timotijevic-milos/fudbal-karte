<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GameFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'home_team' => fake()->regexify('[A-Za-z0-9]{100}'),
            'away_team' => fake()->regexify('[A-Za-z0-9]{100}'),
            'stadium' => fake()->regexify('[A-Za-z0-9]{100}'),
            'starts_at' => fake()->dateTime(),
        ];
    }
}
