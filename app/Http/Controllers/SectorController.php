<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectorStoreRequest;
use App\Http\Requests\SectorUpdateRequest;
use App\Models\Game;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administracija sektora: CRUD (uloga: admin).
 */
class SectorController extends Controller
{
    /**
     * Lista svih sektora.
     */
    public function index(Request $request): View
    {
        $sectors = Sector::all();

        return view('sector.index', [
            'sectors' => $sectors,
        ]);
    }

    /**
     * Forma za novi sektor.
     */
    public function create(Request $request): View
    {
        return view('sector.create', [
            'games' => Game::orderBy('starts_at')->get(),
        ]);
    }

    /**
     * Cuva novi sektor posle validacije.
     */
    public function store(SectorStoreRequest $request): RedirectResponse
    {
        $sector = Sector::create($request->validated());

        $request->session()->flash('sector.id', $sector->id);

        return redirect()->route('sectors.index');
    }

    /**
     * Detalji jednog sektora.
     */
    public function show(Request $request, Sector $sector): View
    {
        return view('sector.show', [
            'sector' => $sector,
        ]);
    }

    /**
     * Forma za izmenu sektora.
     */
    public function edit(Request $request, Sector $sector): View
    {
        return view('sector.edit', [
            'sector' => $sector,
            'games' => Game::orderBy('starts_at')->get(),
        ]);
    }

    /**
     * Cuva izmene sektora.
     */
    public function update(SectorUpdateRequest $request, Sector $sector): RedirectResponse
    {
        $sector->update($request->validated());

        $request->session()->flash('sector.id', $sector->id);

        return redirect()->route('sectors.index');
    }

    /**
     * Brise sektor.
     */
    public function destroy(Request $request, Sector $sector): RedirectResponse
    {
        $sector->delete();

        return redirect()->route('sectors.index');
    }
}
