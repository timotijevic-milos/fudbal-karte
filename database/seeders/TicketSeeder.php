<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Karte sa poznatim siframa, da se lako proba provera na ulazu:
     * FK-DEMO0001 i FK-DEMO0002 - placene (prolaze na ulazu)
     * FK-DEMO0003 - rezervisana, nije placena
     * FK-DEMO0004 i FK-DEMO0005 - placene, rasprodat sektor Jug
     * FK-DEMO0006 - iskoriscena (vec odigrana utakmica)
     */
    public function run(): void
    {
        $games = Game::with('sectors')->orderBy('id')->get();
        $orders = Order::orderBy('id')->get();

        $plan = [
            [$orders[0], $games[0], 'Istok', ['FK-DEMO0001', 'FK-DEMO0002'], Ticket::STATUS_PLACENA],
            [$orders[1], $games[1], 'Sever', ['FK-DEMO0003'], Ticket::STATUS_REZERVISANA],
            [$orders[2], $games[2], 'Jug', ['FK-DEMO0004', 'FK-DEMO0005'], Ticket::STATUS_PLACENA],
            [$orders[3], $games[3], 'Sever', ['FK-DEMO0006'], Ticket::STATUS_ISKORISCENA],
        ];

        foreach ($plan as [$order, $game, $sectorName, $codes, $status]) {
            $sector = $game->sectors->firstWhere('name', $sectorName);

            foreach ($codes as $code) {
                Ticket::create([
                    'order_id' => $order->id,
                    'sector_id' => $sector->id,
                    'code' => $code,
                    'price' => $sector->price,
                    'status' => $status,
                    'used_at' => $status === Ticket::STATUS_ISKORISCENA ? $game->starts_at : null,
                ]);
            }
        }
    }
}
