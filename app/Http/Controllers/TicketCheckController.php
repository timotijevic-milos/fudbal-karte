<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC3: Provera karte na ulazu po sifri (uloga: kontrolor).
 */
class TicketCheckController extends Controller
{
    public function create(): View
    {
        return view('ticket-check.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $code = strtoupper(trim($data['code']));
        $ticket = Ticket::with('sector.game')->where('code', $code)->first();

        if (! $ticket) {
            return back()
                ->withInput()
                ->with('error', 'Karta sa šifrom '.$code.' ne postoji.');
        }

        if (! $ticket->canEnter()) {
            return back()
                ->withInput()
                ->with('error', $ticket->denialReason())
                ->with('ticket_id', $ticket->id);
        }

        $ticket->update([
            'status' => Ticket::STATUS_ISKORISCENA,
            'used_at' => now(),
        ]);

        return redirect()
            ->route('ticket-check.create')
            ->with('status', 'Ulaz odobren: '.$ticket->sector->game->title().', sektor '.$ticket->sector->name.'.')
            ->with('ticket_id', $ticket->id);
    }
}
