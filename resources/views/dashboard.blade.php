<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dobro došli, {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 md:grid-cols-3">
            <a href="{{ route('shop.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:bg-gray-50">
                <h3 class="font-semibold text-lg">Kupi kartu</h3>
                <p class="text-sm text-gray-600 mt-1">Pregled predstojećih utakmica i slobodnih mesta po sektorima.</p>
            </a>
            <a href="{{ route('my-orders.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:bg-gray-50">
                <h3 class="font-semibold text-lg">Moje porudžbine</h3>
                <p class="text-sm text-gray-600 mt-1">Plaćanje, šifre karata i otkazivanje pre utakmice.</p>
            </a>
            @if (Auth::user()->hasRole('kontrolor', 'admin'))
                <a href="{{ route('ticket-check.create') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:bg-gray-50">
                    <h3 class="font-semibold text-lg">Provera karte</h3>
                    <p class="text-sm text-gray-600 mt-1">Unos šifre karte na ulazu na stadion.</p>
                </a>
            @endif
            @if (Auth::user()->isAdmin())
                <a href="{{ route('games.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:bg-gray-50">
                    <h3 class="font-semibold text-lg">Administracija</h3>
                    <p class="text-sm text-gray-600 mt-1">Utakmice, sektori, porudžbine i karte.</p>
                </a>
            @endif
        </div>
    </div>
</x-app-layout>
