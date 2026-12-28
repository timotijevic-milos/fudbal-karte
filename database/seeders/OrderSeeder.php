<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Demo porudzbine u razlicitim stanjima.
     */
    public function run(): void
    {
        $kupac = User::where('email', 'kupac@karte.test')->first();
        $kupac2 = User::where('email', 'kupac2@karte.test')->first();

        Order::create(['user_id' => $kupac->id, 'status' => Order::STATUS_PLACENA, 'paid_at' => now()->subDay()]);
        Order::create(['user_id' => $kupac->id, 'status' => Order::STATUS_KREIRANA]);
        Order::create(['user_id' => $kupac2->id, 'status' => Order::STATUS_PLACENA, 'paid_at' => now()->subDays(2)]);
        Order::create(['user_id' => $kupac->id, 'status' => Order::STATUS_PLACENA, 'paid_at' => now()->subDays(5)]);
    }
}
