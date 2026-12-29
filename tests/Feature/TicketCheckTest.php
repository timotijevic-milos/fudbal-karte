<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature testovi za UC3: provera karte na ulazu po sifri.
 */
class TicketCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_kontrolor_pusta_placenu_kartu_samo_jednom(): void
    {
        $kontrolor = User::factory()->create(['role' => User::ROLE_KONTROLOR]);
        $ticket = Ticket::factory()->paid()->create(['code' => 'FK-TEST0001']);

        $this->actingAs($kontrolor)
            ->post(route('ticket-check.store'), ['code' => 'fk-test0001'])
            ->assertSessionHas('status');

        $this->assertSame(Ticket::STATUS_ISKORISCENA, $ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->used_at);

        $this->actingAs($kontrolor)
            ->post(route('ticket-check.store'), ['code' => 'FK-TEST0001'])
            ->assertSessionHas('error', 'Karta je već iskorišćena.');
    }

    public function test_kupac_nema_pristup_proveri_karata(): void
    {
        $kupac = User::factory()->create(['role' => User::ROLE_KUPAC]);

        $this->actingAs($kupac)->get(route('ticket-check.create'))->assertForbidden();
    }

    public function test_nepostojeca_i_neplacena_karta_se_odbijaju(): void
    {
        $kontrolor = User::factory()->create(['role' => User::ROLE_KONTROLOR]);
        $ticket = Ticket::factory()->create(['code' => 'FK-TEST0002', 'status' => Ticket::STATUS_REZERVISANA]);

        $this->actingAs($kontrolor)
            ->post(route('ticket-check.store'), ['code' => 'FK-NEMA0000'])
            ->assertSessionHas('error', 'Karta sa šifrom FK-NEMA0000 ne postoji.');

        $this->actingAs($kontrolor)
            ->post(route('ticket-check.store'), ['code' => 'FK-TEST0002'])
            ->assertSessionHas('error', 'Karta nije plaćena.');

        $this->assertSame(Ticket::STATUS_REZERVISANA, $ticket->fresh()->status);
    }

    public function test_kontrolor_posle_provere_vidi_kartu_i_njen_status(): void
    {
        $kontrolor = User::factory()->create(['role' => User::ROLE_KONTROLOR]);
        Ticket::factory()->paid()->create(['code' => 'FK-TEST0003']);

        $this->actingAs($kontrolor)
            ->followingRedirects()
            ->post(route('ticket-check.store'), ['code' => 'FK-TEST0003'])
            ->assertOk()
            ->assertSee('Ulaz odobren')
            ->assertSee('Iskorišćena');
    }
}
