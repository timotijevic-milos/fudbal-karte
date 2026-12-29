<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketStoreRequest;
use App\Http\Requests\TicketUpdateRequest;
use App\Models\Order;
use App\Models\Sector;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administracija karata: CRUD (uloga: admin).
 */
class TicketController extends Controller
{
    /**
     * Lista svih karata.
     */
    public function index(Request $request): View
    {
        $tickets = Ticket::all();

        return view('ticket.index', [
            'tickets' => $tickets,
        ]);
    }

    /**
     * Forma za novu kartu.
     */
    public function create(Request $request): View
    {
        return view('ticket.create', [
            'orders' => Order::with('user')->orderByDesc('id')->get(),
            'sectors' => Sector::with('game')->get(),
        ]);
    }

    /**
     * Cuva novu kartu posle validacije.
     */
    public function store(TicketStoreRequest $request): RedirectResponse
    {
        $ticket = Ticket::create($request->validated());

        $request->session()->flash('ticket.id', $ticket->id);

        return redirect()->route('tickets.index');
    }

    /**
     * Detalji jedne karte.
     */
    public function show(Request $request, Ticket $ticket): View
    {
        return view('ticket.show', [
            'ticket' => $ticket,
        ]);
    }

    /**
     * Forma za izmenu karte.
     */
    public function edit(Request $request, Ticket $ticket): View
    {
        return view('ticket.edit', [
            'ticket' => $ticket,
            'orders' => Order::with('user')->orderByDesc('id')->get(),
            'sectors' => Sector::with('game')->get(),
        ]);
    }

    /**
     * Cuva izmene karte.
     */
    public function update(TicketUpdateRequest $request, Ticket $ticket): RedirectResponse
    {
        $ticket->update($request->validated());

        $request->session()->flash('ticket.id', $ticket->id);

        return redirect()->route('tickets.index');
    }

    /**
     * Brise kartu.
     */
    public function destroy(Request $request, Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return redirect()->route('tickets.index');
    }
}
