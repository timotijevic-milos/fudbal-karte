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
}
