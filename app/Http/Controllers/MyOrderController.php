<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Porudzbine prijavljenog kupca: pregled, simulirano placanje
 * i UC2 - otkazivanje porudzbine pre utakmice.
 */
class MyOrderController extends Controller
{
    /**
     * Lista porudzbina prijavljenog kupca.
     */
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with('tickets.sector.game')
            ->latest()
            ->get();

        return view('my-orders.index', ['orders' => $orders]);
    }

    /**
     * Detalji jedne porudzbine sa kartama.
     */
    public function show(Request $request, Order $order): View
    {
        $this->ensureOwner($request, $order);
        $order->load('tickets.sector.game');

        return view('my-orders.show', [
            'order' => $order,
            'hasUsedTicket' => $order->tickets->contains('status', Ticket::STATUS_ISKORISCENA),
        ]);
    }

    /**
     * Simulirano placanje: porudzbina i sve njene karte postaju "placena".
     */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        $this->ensureOwner($request, $order);

        $paid = DB::transaction(function () use ($order) {
            // Ponovo citamo porudzbinu, da se ne plati ako je u medjuvremenu otkazana.
            $order->refresh()->load('tickets.sector.game');
            $game = $order->tickets->first()?->sector->game;

            if (! $order->canBePaid() || ! $game || $game->hasStarted()) {
                return false;
            }

            $order->update([
                'status' => Order::STATUS_PLACENA,
                'paid_at' => now(),
            ]);
            $order->tickets()->update(['status' => Ticket::STATUS_PLACENA]);

            return true;
        });

        if (! $paid) {
            return back()->with('error', 'Ova porudžbina ne može da se plati.');
        }

        return redirect()
            ->route('my-orders.show', $order)
            ->with('status', 'Plaćanje je uspešno. Šifre karata pokažite na ulazu.');
    }

    /**
     * UC2: Otkazivanje porudzbine pre pocetka utakmice.
     * Karte postaju "otkazana" i mesta se oslobadjaju.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->ensureOwner($request, $order);

        $cancelled = DB::transaction(function () use ($order) {
            // Ponovo citamo porudzbinu i karte, da provera vazi za trenutno stanje.
            $order->refresh()->load('tickets.sector.game');
            $game = $order->tickets->first()?->sector->game;
            $hasUsedTicket = $order->tickets->contains('status', Ticket::STATUS_ISKORISCENA);

            if (! $game || ! $order->canBeCancelled($game->starts_at, $hasUsedTicket)) {
                return false;
            }

            $order->update(['status' => Order::STATUS_OTKAZANA]);
            $order->tickets()->update(['status' => Ticket::STATUS_OTKAZANA]);

            return true;
        });

        if (! $cancelled) {
            return back()->with('error', 'Porudžbina ne može da se otkaže (utakmica je počela, karta je iskorišćena ili je porudžbina već otkazana).');
        }

        return redirect()
            ->route('my-orders.show', $order)
            ->with('status', 'Porudžbina je otkazana, mesta su oslobođena.');
    }

    /**
     * Kupac vidi i menja samo svoje porudzbine, inace 403.
     */
    private function ensureOwner(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 403);
    }
}
