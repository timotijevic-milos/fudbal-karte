<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature testovi za REST API resurs /api/games.
 */
class GameApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_kolekcija_utakmica_vraca_json(): void
    {
        $game = Game::factory()->create();
        Sector::factory()->create(['game_id' => $game->id, 'capacity' => 100]);

        $this->getJson('/api/games')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.home_team', $game->home_team)
            ->assertJsonPath('data.0.sectors.0.available_seats', 100);
    }

    public function test_izmene_preko_api_ja_traze_token_administratora(): void
    {
        $payload = ['home_team' => 'Partizan', 'away_team' => 'TSC', 'stadium' => 'Stadion Partizana', 'starts_at' => '2027-02-01 18:00'];

        $this->postJson('/api/games', $payload)->assertUnauthorized();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $token = $admin->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson('/api/games', $payload)
            ->assertCreated()
            ->assertJsonPath('data.home_team', 'Partizan');
    }

    public function test_get_jedne_utakmice_vraca_200_a_za_nepostojecu_404(): void
    {
        $game = Game::factory()->create();

        $this->getJson('/api/games/'.$game->id)
            ->assertOk()
            ->assertJsonPath('data.id', $game->id);

        $this->getJson('/api/games/999')->assertNotFound();
    }

    public function test_administrator_menja_utakmicu(): void
    {
        $game = Game::factory()->create();

        $this->withToken($this->token(User::ROLE_ADMIN))
            ->putJson('/api/games/'.$game->id, [
                'home_team' => 'Vojvodina',
                'away_team' => 'TSC',
                'stadium' => 'Karađorđe',
                'starts_at' => '2027-02-10 17:00',
            ])
            ->assertOk()
            ->assertJsonPath('data.home_team', 'Vojvodina');

        $this->assertDatabaseHas('games', ['id' => $game->id, 'home_team' => 'Vojvodina']);
    }

    public function test_administrator_brise_utakmicu(): void
    {
        $game = Game::factory()->create();

        $this->withToken($this->token(User::ROLE_ADMIN))
            ->deleteJson('/api/games/'.$game->id)
            ->assertNoContent();

        $this->assertDatabaseMissing('games', ['id' => $game->id]);
    }

    public function test_neispravni_podaci_vracaju_422_i_nista_se_ne_cuva(): void
    {
        $this->withToken($this->token(User::ROLE_ADMIN))
            ->postJson('/api/games', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['home_team', 'away_team', 'stadium', 'starts_at']);

        $this->assertDatabaseCount('games', 0);
    }

    public function test_kupac_ne_moze_da_menja_podatke_preko_api_ja(): void
    {
        $game = Game::factory()->create();

        $this->withToken($this->token(User::ROLE_KUPAC))
            ->deleteJson('/api/games/'.$game->id)
            ->assertForbidden();

        $this->assertDatabaseHas('games', ['id' => $game->id]);
    }

    public function test_prijava_preko_api_ja_vraca_token_ili_401(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->postJson('/api/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token', 'role']);

        $this->postJson('/api/login', ['email' => $admin->email, 'password' => 'pogresna'])
            ->assertUnauthorized();
    }

    /**
     * Token korisnika sa zadatom ulogom.
     */
    private function token(string $role): string
    {
        return User::factory()->create(['role' => $role])->createToken('test')->plainTextToken;
    }
}
