<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Utakmica #{{ $game->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('admin.menu')
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-2 gap-y-2 text-sm">
                    <dt class="font-medium text-gray-500">Domaćin</dt><dd>{{ $game->home_team }}</dd>
                    <dt class="font-medium text-gray-500">Gost</dt><dd>{{ $game->away_team }}</dd>
                    <dt class="font-medium text-gray-500">Stadion</dt><dd>{{ $game->stadium }}</dd>
                    <dt class="font-medium text-gray-500">Početak</dt><dd>{{ $game->starts_at->format('d.m.Y. H:i') }}</dd>
                </dl>
                <div class="mt-6">
                    <a href="{{ route('games.edit', $game) }}" class="underline">Izmena</a>
                    <a href="{{ route('games.index') }}" class="underline ms-3">Nazad</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
