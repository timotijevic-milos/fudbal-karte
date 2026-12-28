<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Tri predstojece utakmice i jedna vec odigrana.
     */
    public function run(): void
    {
        $games = [
            ['home_team' => 'Partizan', 'away_team' => 'Crvena zvezda', 'stadium' => 'Stadion Partizana', 'starts_at' => now()->addDays(10)->setTime(18, 0)],
            ['home_team' => 'Crvena zvezda', 'away_team' => 'Vojvodina', 'stadium' => 'Stadion Rajko Mitić', 'starts_at' => now()->addDays(17)->setTime(20, 0)],
            ['home_team' => 'Čukarički', 'away_team' => 'TSC', 'stadium' => 'Stadion Čukaričkog', 'starts_at' => now()->addDays(24)->setTime(17, 0)],
            ['home_team' => 'Radnički Niš', 'away_team' => 'Partizan', 'stadium' => 'Stadion Čair', 'starts_at' => now()->subDays(3)->setTime(16, 0)],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}
