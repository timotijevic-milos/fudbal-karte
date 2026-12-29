<x-app-layout>
    @php($game = $order->tickets->first()?->sector->game)

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Porudžbina #{{ $order->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($game)
                    <p class="text-lg font-semibold">{{ $game->title() }}</p>
                    <p class="text-sm text-gray-600 mb-4">{{ $game->stadium }} · {{ $game->starts_at->format('d.m.Y. H:i') }}</p>
                @endif

                <p class="mb-4">Status: @include('partials.status-badge', ['status' => $order->status])
                    · Ukupno: <strong>{{ number_format($order->total(), 0, ',', '.') }} RSD</strong></p>

                <table class="w-full text-sm mb-6">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Šifra karte</th>
                            <th>Sektor</th>
                            <th>Cena</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->tickets as $ticket)
                            <tr class="border-b">
                                <td class="py-2 font-mono">{{ $ticket->code }}</td>
                                <td>{{ $ticket->sector->name }}</td>
                                <td>{{ number_format($ticket->price, 0, ',', '.') }} RSD</td>
                                <td>@include('partials.status-badge', ['status' => $ticket->status])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex gap-4">
                    @if ($order->canBePaid() && $game && ! $game->hasStarted())
                        <form method="POST" action="{{ route('my-orders.pay', $order) }}">
                            @csrf
                            <x-primary-button>Plati (simulacija)</x-primary-button>
                        </form>
                    @endif
                    @if ($game && $order->canBeCancelled($game->starts_at, $order->tickets->contains('status', \App\Models\Ticket::STATUS_ISKORISCENA)))
                        <form method="POST" action="{{ route('my-orders.cancel', $order) }}" onsubmit="return confirm('Da li sigurno želite da otkažete porudžbinu?')">
                            @csrf
                            <x-danger-button>Otkaži porudžbinu</x-danger-button>
                        </form>
                    @endif
                </div>
            </div>

            <a href="{{ route('my-orders.index') }}" class="inline-block mt-4 underline text-sm">← Sve porudžbine</a>
        </div>
    </div>
</x-app-layout>
