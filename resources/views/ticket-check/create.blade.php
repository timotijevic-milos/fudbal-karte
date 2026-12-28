<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Provera karte na ulazu</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')

            @if (session('ticket_id') && ($ticket = \App\Models\Ticket::with('sector.game')->find(session('ticket_id'))))
                <div class="bg-white shadow-sm sm:rounded-lg p-4 mb-4 text-sm">
                    <p><strong>{{ $ticket->code }}</strong> · @include('partials.status-badge', ['status' => $ticket->status])</p>
                    <p class="text-gray-600">{{ $ticket->sector->game->title() }} · sektor {{ $ticket->sector->name }}</p>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('ticket-check.store') }}" class="flex items-end gap-4">
                    @csrf
                    <div class="flex-1">
                        <x-input-label for="code" value="Šifra karte" />
                        <x-text-input id="code" name="code" class="mt-1 w-full font-mono uppercase" placeholder="FK-XXXXXXXX" value="{{ old('code') }}" autofocus required />
                    </div>
                    <x-primary-button>Proveri</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
