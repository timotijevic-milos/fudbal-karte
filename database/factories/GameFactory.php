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
        $teams = ['Partizan', 'Crvena zvezda', 'Vojvodina', 'Čukarički', 'Radnički Niš', 'TSC', 'Novi Pazar', 'Spartak'];
        $home = fake()->randomElement($teams);
        $away = fake()->randomElement(array_values(array_diff($teams, [$home])));

        return [
            'home_team' => $home,
            'away_team' => $away,
            'stadium' => 'Stadion '.$home,
            'starts_at' => fake()->dateTimeBetween('+3 days', '+2 months'),
        ];
    }
}
