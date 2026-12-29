<?php

namespace App\Http\Controllers;

use App\Http\Requests\GameStoreRequest;
use App\Http\Requests\GameUpdateRequest;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administracija utakmica: CRUD (uloga: admin).
 */
class GameController extends Controller
{
    /**
     * Lista svih utakmica.
     */
    public function index(Request $request): View
    {
        $games = Game::all();

        return view('game.index', [
            'games' => $games,
        ]);
    }

    /**
     * Forma za novu utakmicu.
     */
    public function create(Request $request): View
    {
        return view('game.create');
    }

    /**
     * Cuva novu utakmicu posle validacije.
     */
    public function store(GameStoreRequest $request): RedirectResponse
    {
        $game = Game::create($request->validated());

        $request->session()->flash('game.id', $game->id);

        return redirect()->route('games.index');
    }

    /**
     * Detalji jedne utakmice.
     */
    public function show(Request $request, Game $game): View
    {
        return view('game.show', [
            'game' => $game,
        ]);
    }

    /**
     * Forma za izmenu utakmice.
     */
    public function edit(Request $request, Game $game): View
    {
        return view('game.edit', [
            'game' => $game,
        ]);
    }

    /**
     * Cuva izmene utakmice.
     */
    public function update(GameUpdateRequest $request, Game $game): RedirectResponse
    {
        $game->update($request->validated());

        $request->session()->flash('game.id', $game->id);

        return redirect()->route('games.index');
    }

    /**
     * Brise utakmicu.
     */
    public function destroy(Request $request, Game $game): RedirectResponse
    {
        $game->delete();

        return redirect()->route('games.index');
    }
}
