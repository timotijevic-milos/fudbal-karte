<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Order;
use App\Models\Sector;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature testovi za porudzbine kupca: placanje i UC2 - otkazivanje.
 */
class CancelOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_kupac_placa_porudzbinu_i_karte_postaju_placene(): void
    {
        $order = $this->porudzbinaSaKartom();

        $this->actingAs($order->user)->post(route('my-orders.pay', $order))->assertSessionHas('status');

        $this->assertSame(Order::STATUS_PLACENA, $order->fresh()->status);
        $this->assertSame(Ticket::STATUS_PLACENA, $order->tickets()->first()->status);
    }

    public function test_tudja_porudzbina_ne_moze_da_se_vidi_plati_ni_otkaze(): void
    {
        $order = $this->porudzbinaSaKartom();
        $drugiKupac = User::factory()->create();

        $this->actingAs($drugiKupac)->get(route('my-orders.show', $order))->assertForbidden();
        $this->actingAs($drugiKupac)->post(route('my-orders.pay', $order))->assertForbidden();
        $this->actingAs($drugiKupac)->post(route('my-orders.cancel', $order))->assertForbidden();

        $this->assertSame(Order::STATUS_KREIRANA, $order->fresh()->status);
    }

    public function test_porudzbina_ne_moze_da_se_otkaze_kada_je_utakmica_pocela(): void
    {
        $order = $this->porudzbinaSaKartom(['starts_at' => now()->subHour()]);

        $this->actingAs($order->user)->post(route('my-orders.cancel', $order))->assertSessionHas('error');

        $this->assertSame(Order::STATUS_KREIRANA, $order->fresh()->status);
    }

    public function test_porudzbina_sa_iskoriscenom_kartom_ne_moze_da_se_otkaze(): void
    {
        $order = $this->porudzbinaSaKartom();
        $order->tickets()->update(['status' => Ticket::STATUS_ISKORISCENA]);

        $this->actingAs($order->user)->post(route('my-orders.cancel', $order))->assertSessionHas('error');

        $this->assertSame(Order::STATUS_KREIRANA, $order->fresh()->status);
    }

    public function test_kupac_vidi_svoje_porudzbine_i_sifru_karte(): void
    {
        $order = $this->porudzbinaSaKartom();
        $sifra = $order->tickets()->first()->code;

        $this->actingAs($order->user)->get(route('my-orders.index'))->assertOk();
        $this->actingAs($order->user)->get(route('my-orders.show', $order))->assertOk()->assertSee($sifra);
    }

    /**
     * Pravi porudzbinu sa jednom kartom za zadatu utakmicu.
     */
    private function porudzbinaSaKartom(array $utakmica = []): Order
    {
        $game = Game::factory()->create($utakmica);
        $sector = Sector::factory()->create(['game_id' => $game->id]);
        $order = Order::factory()->create();
        Ticket::factory()->create(['order_id' => $order->id, 'sector_id' => $sector->id]);

        return $order;
    }
}
