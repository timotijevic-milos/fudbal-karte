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
 * Feature testovi za referentni slucaj upotrebe UC1:
 * kupovina karte uz proveru slobodnih mesta u sektoru.
 */
class PurchaseTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_kupac_kupuje_karte_i_smanjuje_se_broj_slobodnih_mesta(): void
    {
        $kupac = User::factory()->create();
        $game = Game::factory()->create(['starts_at' => now()->addWeek()]);
        $sector = Sector::factory()->create(['game_id' => $game->id, 'capacity' => 10, 'price' => 1200]);

        $response = $this->actingAs($kupac)->post(route('shop.buy', $game), [
            'sector_id' => $sector->id,
            'quantity' => 3,
        ]);

        $order = Order::first();
        $response->assertRedirect(route('my-orders.show', $order));
        $this->assertSame($kupac->id, $order->user_id);
        $this->assertSame(Order::STATUS_KREIRANA, $order->status);
        $this->assertSame(3, $order->tickets()->where('status', Ticket::STATUS_REZERVISANA)->count());
        $this->assertSame(7, $sector->fresh()->availableSeats());
        $this->assertEquals(3600, $order->fresh()->total());
    }

    public function test_kupovina_se_odbija_kada_u_sektoru_nema_dovoljno_mesta(): void
    {
        $kupac = User::factory()->create();
        $game = Game::factory()->create(['starts_at' => now()->addWeek()]);
        $sector = Sector::factory()->create(['game_id' => $game->id, 'capacity' => 2]);

        $response = $this->actingAs($kupac)->post(route('shop.buy', $game), [
            'sector_id' => $sector->id,
            'quantity' => 3,
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertSame(0, Ticket::count());
        $this->assertSame(0, Order::count());
    }

    public function test_otkazane_karte_oslobadjaju_mesta(): void
    {
        $kupac = User::factory()->create();
        $game = Game::factory()->create(['starts_at' => now()->addWeek()]);
        $sector = Sector::factory()->create(['game_id' => $game->id, 'capacity' => 2]);
        $order = Order::factory()->paid()->create(['user_id' => $kupac->id]);
        Ticket::factory()->count(2)->paid()->create(['order_id' => $order->id, 'sector_id' => $sector->id]);

        $this->assertSame(0, $sector->availableSeats());

        $this->actingAs($kupac)->post(route('my-orders.cancel', $order))
            ->assertRedirect(route('my-orders.show', $order));

        $this->assertSame(Order::STATUS_OTKAZANA, $order->fresh()->status);
        $this->assertSame(2, $sector->availableSeats());
    }

    public function test_kupovina_i_placanje_nisu_moguci_kada_je_utakmica_pocela(): void
    {
        $kupac = User::factory()->create();
        $game = Game::factory()->create(['starts_at' => now()->subHour()]);
        $sector = Sector::factory()->create(['game_id' => $game->id, 'capacity' => 10]);

        $this->actingAs($kupac)
            ->post(route('shop.buy', $game), ['sector_id' => $sector->id, 'quantity' => 1])
            ->assertSessionHasErrors('sector_id');
        $this->assertSame(0, Order::count());

        $order = Order::factory()->create(['user_id' => $kupac->id, 'status' => Order::STATUS_KREIRANA]);
        Ticket::factory()->create(['order_id' => $order->id, 'sector_id' => $sector->id]);

        $this->actingAs($kupac)->post(route('my-orders.pay', $order))->assertSessionHas('error');
        $this->assertSame(Order::STATUS_KREIRANA, $order->fresh()->status);
    }
}
