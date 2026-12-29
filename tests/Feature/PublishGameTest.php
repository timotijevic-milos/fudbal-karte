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
 * Feature testovi za UC4: pustanje karata u prodaju (administrator).
 */
class PublishGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_unosi_utakmicu_i_sektor_a_kupac_ih_vidi(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $kupac = User::factory()->create();

        $this->actingAs($admin)->post(route('games.store'), [
            'home_team' => 'Partizan',
            'away_team' => 'Vojvodina',
            'stadium' => 'Stadion Partizana',
            'starts_at' => now()->addWeek()->format('Y-m-d H:i'),
        ])->assertRedirect(route('games.index'));
        $game = Game::first();

        $this->actingAs($admin)->post(route('sectors.store'), [
            'game_id' => $game->id,
            'name' => 'Istok',
            'capacity' => 200,
            'price' => 1500,
        ])->assertRedirect(route('sectors.index'));

        $this->actingAs($kupac)->get(route('shop.index'))->assertOk()->assertSee('Vojvodina');
        $this->actingAs($kupac)->get(route('shop.show', $game))->assertOk()->assertSee('Istok');
    }

    public function test_utakmica_bez_obaveznih_podataka_se_ne_cuva(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('games.store'), [])
            ->assertSessionHasErrors(['home_team', 'away_team', 'stadium', 'starts_at']);

        $this->assertSame(0, Game::count());
    }

    public function test_kupac_nema_pristup_administraciji(): void
    {
        $kupac = User::factory()->create();

        $this->actingAs($kupac)->get(route('games.index'))->assertForbidden();
        $this->actingAs($kupac)->post(route('games.store'), [])->assertForbidden();
    }

    public function test_sve_stranice_administracije_se_otvaraju(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $ticket = Ticket::factory()->create();

        $stavke = ['games' => Game::first(), 'sectors' => Sector::first(), 'orders' => Order::first(), 'tickets' => $ticket];

        foreach ($stavke as $ruta => $stavka) {
            $this->actingAs($admin)->get(route($ruta.'.index'))->assertOk();
            $this->actingAs($admin)->get(route($ruta.'.create'))->assertOk();
            $this->actingAs($admin)->get(route($ruta.'.show', $stavka))->assertOk();
            $this->actingAs($admin)->get(route($ruta.'.edit', $stavka))->assertOk();
        }
    }
}
