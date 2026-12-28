<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Karta #{{ $ticket->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('admin.menu')
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-2 gap-y-2 text-sm">
                    <dt class="font-medium text-gray-500">Šifra</dt><dd>{{ $ticket->code }}</dd>
                    <dt class="font-medium text-gray-500">Porudžbina</dt><dd>{{ '#'.$ticket->order_id }}</dd>
                    <dt class="font-medium text-gray-500">Utakmica</dt><dd>{{ $ticket->sector->game->title() }}</dd>
                    <dt class="font-medium text-gray-500">Sektor</dt><dd>{{ $ticket->sector->name }}</dd>
                    <dt class="font-medium text-gray-500">Status</dt><dd>{!! view('partials.status-badge', ['status' => $ticket->status])->render() !!}</dd>
                </dl>
                <div class="mt-6">
                    <a href="{{ route('tickets.edit', $ticket) }}" class="underline">Izmena</a>
                    <a href="{{ route('tickets.index') }}" class="underline ms-3">Nazad</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
