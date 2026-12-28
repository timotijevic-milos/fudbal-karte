<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sektor #{{ $sector->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('admin.menu')
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-2 gap-y-2 text-sm">
                    <dt class="font-medium text-gray-500">Utakmica</dt><dd>{{ $sector->game->title() }}</dd>
                    <dt class="font-medium text-gray-500">Naziv</dt><dd>{{ $sector->name }}</dd>
                    <dt class="font-medium text-gray-500">Kapacitet</dt><dd>{{ $sector->capacity }}</dd>
                    <dt class="font-medium text-gray-500">Cena</dt><dd>{{ $sector->price }}</dd>
                    <dt class="font-medium text-gray-500">Slobodno</dt><dd>{{ $sector->availableSeats() }}</dd>
                </dl>
                <div class="mt-6">
                    <a href="{{ route('sectors.edit', $sector) }}" class="underline">Izmena</a>
                    <a href="{{ route('sectors.index') }}" class="underline ms-3">Nazad</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
