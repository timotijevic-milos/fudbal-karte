<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Moje porudžbine</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($orders->isEmpty())
                    <p class="text-gray-600">Nemate porudžbina. <a href="{{ route('shop.index') }}" class="underline">Pogledajte utakmice.</a></p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2">Br.</th>
                                <th>Utakmica</th>
                                <th>Karata</th>
                                <th>Iznos</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr class="border-b">
                                    <td class="py-2">#{{ $order->id }}</td>
                                    <td>{{ $order->tickets->first()?->sector->game->title() }}</td>
                                    <td>{{ $order->tickets->count() }}</td>
                                    <td>{{ number_format($order->total(), 0, ',', '.') }} RSD</td>
                                    <td>@include('partials.status-badge', ['status' => $order->status])</td>
                                    <td class="text-right"><a href="{{ route('my-orders.show', $order) }}" class="underline">Detalji</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
