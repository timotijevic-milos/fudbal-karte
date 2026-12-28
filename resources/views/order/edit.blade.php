<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Izmena: Porudžbina #{{ $order->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('admin.menu')
            @include('partials.flash')

            <form method="POST" action="{{ route('orders.update', $order) }}" class="bg-white shadow-sm sm:rounded-lg p-6">
            @csrf
            @method('PUT')
            @include('order._form')
            <x-primary-button>Sačuvaj</x-primary-button>
            <a href="{{ route('orders.index') }}" class="ms-3 underline text-sm">Nazad</a>
            </form>
        </div>
    </div>
</x-app-layout>
