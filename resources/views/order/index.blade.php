<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administracija: Porudžbine</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @include('admin.menu')
            @include('partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between mb-4">
                    <h3 class="font-semibold">Porudžbine ({{ $orders->count() }})</h3>
                    <a href="{{ route('orders.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white">+ Dodaj</a>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2 pe-4">Br.</th>
                            <th class="py-2 pe-4">Kupac</th>
                            <th class="py-2 pe-4">Karata</th>
                            <th class="py-2 pe-4">Iznos</th>
                            <th class="py-2 pe-4">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $item)
                            <tr class="border-b">
                                <td class="py-2 pe-4">{{ $item->id }}</td>
                                <td class="py-2 pe-4">{{ $item->user->name }}</td>
                                <td class="py-2 pe-4">{{ $item->tickets->count() }}</td>
                                <td class="py-2 pe-4">{{ $item->total() }}</td>
                                <td class="py-2 pe-4">{!! view('partials.status-badge', ['status' => $item->status])->render() !!}</td>
                                <td class="py-2 text-right whitespace-nowrap">
                                    <a href="{{ route('orders.show', $item) }}" class="underline">Prikaz</a>
                                    <a href="{{ route('orders.edit', $item) }}" class="underline ms-2">Izmena</a>
                                    <form method="POST" action="{{ route('orders.destroy', $item) }}" class="inline" onsubmit="return confirm('Obrisati?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="underline text-red-600 ms-2">Brisanje</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
