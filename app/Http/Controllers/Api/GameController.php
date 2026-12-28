<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\GameStoreRequest;
use App\Http\Requests\Api\GameUpdateRequest;
use App\Http\Resources\Api\GameCollection;
use App\Http\Resources\Api\GameResource;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * REST API resurs za utakmice (CRUD, JSON odgovori).
 */
class GameController extends Controller
{
    /**
     * GET /api/games - kolekcija utakmica sa sektorima (200).
     */
    public function index(Request $request): GameCollection
    {
        $games = Game::with('sectors')->orderBy('starts_at')->get();

        return new GameCollection($games);
    }

    /**
     * POST /api/games - nova utakmica (201).
     */
    public function store(GameStoreRequest $request): GameResource
    {
        $game = Game::create($request->validated());

        return new GameResource($game);
    }

    /**
     * GET /api/games/{id} - jedna utakmica (200 ili 404).
     */
    public function show(Request $request, Game $game): GameResource
    {
        return new GameResource($game->load('sectors'));
    }

    /**
     * PUT /api/games/{id} - izmena utakmice (200).
     */
    public function update(GameUpdateRequest $request, Game $game): GameResource
    {
        $game->update($request->validated());

        return new GameResource($game);
    }

    /**
     * DELETE /api/games/{id} - brisanje (204).
     */
    public function destroy(Request $request, Game $game): Response
    {
        $game->delete();

        return response()->noContent();
    }
}
