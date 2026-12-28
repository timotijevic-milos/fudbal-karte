<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    /**
     * Cetiri sektora po utakmici. Jug na trecoj utakmici ima samo 2 mesta
     * (oba prodata u TicketSeeder-u), da se vidi rasprodat sektor.
     */
    public function run(): void
    {
        $sectors = [
            ['name' => 'Sever', 'capacity' => 300, 'price' => 800],
            ['name' => 'Jug', 'capacity' => 300, 'price' => 800],
            ['name' => 'Istok', 'capacity' => 200, 'price' => 1500],
            ['name' => 'Zapad (VIP)', 'capacity' => 50, 'price' => 2500],
        ];

        foreach (Game::orderBy('id')->get() as $index => $game) {
            foreach ($sectors as $sector) {
                if ($index === 2 && $sector['name'] === 'Jug') {
                    $sector['capacity'] = 2;
                }

                Sector::create($sector + ['game_id' => $game->id]);
            }
        }
    }
}
