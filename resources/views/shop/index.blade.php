<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Predstojeće utakmice</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')

            @forelse ($games as $game)
                <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $game->title() }}</h3>
                        <p class="text-sm text-gray-600">{{ $game->stadium }} · {{ $game->starts_at->format('d.m.Y. H:i') }}</p>
                    </div>
                    <a href="{{ route('shop.show', $game) }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">Izaberi sektor</a>
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-600">Trenutno nema utakmica u prodaji.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
