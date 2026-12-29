<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectorStoreRequest;
use App\Http\Requests\SectorUpdateRequest;
use App\Models\Game;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SectorController extends Controller
{
    public function index(Request $request): View
    {
        $sectors = Sector::all();

        return view('sector.index', [
            'sectors' => $sectors,
        ]);
    }

    public function create(Request $request): View
    {
        return view('sector.create', [
            'games' => Game::orderBy('starts_at')->get(),
        ]);
    }

    public function store(SectorStoreRequest $request): RedirectResponse
    {
        $sector = Sector::create($request->validated());

        $request->session()->flash('sector.id', $sector->id);

        return redirect()->route('sectors.index');
    }

    public function show(Request $request, Sector $sector): View
    {
        return view('sector.show', [
            'sector' => $sector,
        ]);
    }

    public function edit(Request $request, Sector $sector): View
    {
        return view('sector.edit', [
            'sector' => $sector,
            'games' => Game::orderBy('starts_at')->get(),
        ]);
    }

    public function update(SectorUpdateRequest $request, Sector $sector): RedirectResponse
    {
        $sector->update($request->validated());

        $request->session()->flash('sector.id', $sector->id);

        return redirect()->route('sectors.index');
    }

    public function destroy(Request $request, Sector $sector): RedirectResponse
    {
        $sector->delete();

        return redirect()->route('sectors.index');
    }
}
