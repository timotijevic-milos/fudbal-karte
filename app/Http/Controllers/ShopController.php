<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Models\Sector;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * UC1 (referentni): Kupovina karte uz proveru slobodnih mesta u sektoru.
 */
class ShopController extends Controller
{
    public const MAX_TICKETS_PER_ORDER = 4;

    /**
     * Ako je baza zauzeta drugom kupovinom, Laravel ponavlja transakciju
     * od pocetka, pa se slobodna mesta ponovo proveravaju.
     */
    private const TRANSACTION_ATTEMPTS = 5;

    /**
     * Lista predstojecih utakmica.
     */
    public function index(): View
    {
        $games = Game::where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get();

        return view('shop.index', ['games' => $games]);
    }

    /**
     * Detalji utakmice sa sektorima i brojem slobodnih mesta.
     */
    public function show(Game $game): View
    {
        $game->load('sectors');

        return view('shop.show', [
            'game' => $game,
            'maxTickets' => self::MAX_TICKETS_PER_ORDER,
        ]);
    }

    /**
     * Kupovina: proverava slobodna mesta i pravi porudzbinu sa kartama
     * u stanju "rezervisana". Placanje je sledeci korak.
     */
    public function buy(Request $request, Game $game): RedirectResponse
    {
        $data = $request->validate([
            'sector_id' => ['required', 'integer', 'exists:sectors,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.self::MAX_TICKETS_PER_ORDER],
        ]);

        if ($game->hasStarted()) {
            throw ValidationException::withMessages([
                'sector_id' => 'Prodaja karata za ovu utakmicu je završena.',
            ]);
        }

        $order = DB::transaction(function () use ($data, $game, $request) {
            // Zakljucavamo red sektora da dve kupovine ne prodaju ista mesta.
            $sector = Sector::whereKey($data['sector_id'])
                ->where('game_id', $game->id)
                ->lockForUpdate()
                ->first();

            if (! $sector) {
                throw ValidationException::withMessages([
                    'sector_id' => 'Izabrani sektor ne pripada ovoj utakmici.',
                ]);
            }

            if ($sector->availableSeats() < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'U sektoru '.$sector->name.' nema dovoljno slobodnih mesta (slobodno: '.$sector->availableSeats().').',
                ]);
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'status' => Order::STATUS_KREIRANA,
            ]);

            for ($i = 0; $i < $data['quantity']; $i++) {
                $order->tickets()->create([
                    'sector_id' => $sector->id,
                    'code' => $this->uniqueCode(),
                    'price' => $sector->price,
                    'status' => Ticket::STATUS_REZERVISANA,
                ]);
            }

            return $order;
        }, self::TRANSACTION_ATTEMPTS);

        return redirect()
            ->route('my-orders.show', $order)
            ->with('status', 'Karte su rezervisane. Platite porudžbinu da biste ih potvrdili.');
    }

    /**
     * Sifra karte koja jos ne postoji u bazi.
     */
    private function uniqueCode(): string
    {
        do {
            $code = Ticket::generateCode();
        } while (Ticket::where('code', $code)->exists());

        return $code;
    }
}
