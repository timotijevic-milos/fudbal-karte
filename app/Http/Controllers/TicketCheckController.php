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
    /**
     * Stranica sa poljem za sifru karte.
     */
    public function create(): View
    {
        // Karta iz prethodne provere, da kontrolor vidi njen sektor i status.
        $ticket = Ticket::with('sector.game')->find(session('ticket_id'));

        return view('ticket-check.create', ['ticket' => $ticket]);
    }

    /**
     * Proverava kartu i upisuje ulazak ako je placena.
     */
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

        // Uslov je u samom UPDATE upitu: ako dva kontrolora u istom trenutku
        // provere istu kartu, samo jedan menja red i pusta kupca.
        $entered = $ticket->canEnter() && Ticket::whereKey($ticket->id)
            ->where('status', Ticket::STATUS_PLACENA)
            ->update([
                'status' => Ticket::STATUS_ISKORISCENA,
                'used_at' => now(),
            ]) === 1;

        if (! $entered) {
            return back()
                ->withInput()
                ->with('error', $ticket->refresh()->denialReason())
                ->with('ticket_id', $ticket->id);
        }

        return redirect()
            ->route('ticket-check.create')
            ->with('status', 'Ulaz odobren: '.$ticket->sector->game->title().', sektor '.$ticket->sector->name.'.')
            ->with('ticket_id', $ticket->id);
    }
}
