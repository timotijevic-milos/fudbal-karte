<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\GameStoreRequest;
use App\Http\Requests\Api\GameUpdateRequest;
use App\Http\Requests\GameStoreRequest;
use App\Http\Requests\GameUpdateRequest;
use App\Http\Resources\Api\GameCollection;
use App\Http\Resources\Api\GameResource;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): GameCollection
    {
        $games = Game::all();

        return new GameCollection($games);
    }

    public function store(GameStoreRequest $request): GameResource
    {
        $game = Game::create($request->validated());

        return new GameResource($game);
    }

    public function show(Request $request, Game $game): GameResource
    {
        return new GameResource($game);
    }

    public function update(GameUpdateRequest $request, Game $game): GameResource
    {
        $game->update($request->validated());

        return new GameResource($game);
    }

    public function destroy(Request $request, Game $game): Response
    {
        $game->delete();

        return response()->noContent();
    }
}
