<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Porudžbina #{{ $order->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('admin.menu')
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-2 gap-y-2 text-sm">
                    <dt class="font-medium text-gray-500">Br.</dt><dd>{{ $order->id }}</dd>
                    <dt class="font-medium text-gray-500">Kupac</dt><dd>{{ $order->user->name }}</dd>
                    <dt class="font-medium text-gray-500">Karata</dt><dd>{{ $order->tickets->count() }}</dd>
                    <dt class="font-medium text-gray-500">Iznos</dt><dd>{{ $order->total() }}</dd>
                    <dt class="font-medium text-gray-500">Status</dt><dd>{!! view('partials.status-badge', ['status' => $order->status])->render() !!}</dd>
                </dl>
                <div class="mt-6">
                    <a href="{{ route('orders.edit', $order) }}" class="underline">Izmena</a>
                    <a href="{{ route('orders.index') }}" class="underline ms-3">Nazad</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
