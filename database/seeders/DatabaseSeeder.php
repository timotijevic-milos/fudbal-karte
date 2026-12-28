<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Demo korisnici (lozinka za sve: password) i pocetni podaci.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Administrator', 'email' => 'admin@karte.test', 'role' => User::ROLE_ADMIN],
            ['name' => 'Marko Petrović', 'email' => 'kupac@karte.test', 'role' => User::ROLE_KUPAC],
            ['name' => 'Jelena Jovanović', 'email' => 'kupac2@karte.test', 'role' => User::ROLE_KUPAC],
            ['name' => 'Dragan Kontrolor', 'email' => 'kontrolor@karte.test', 'role' => User::ROLE_KONTROLOR],
        ];

        foreach ($users as $user) {
            User::factory()->create($user);
        }

        $this->call([
            GameSeeder::class,
            SectorSeeder::class,
            OrderSeeder::class,
            TicketSeeder::class,
        ]);
    }
}
