<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $game->title() }}</h2>
        <p class="text-sm text-gray-600">{{ $game->stadium }} · {{ $game->starts_at->format('d.m.Y. H:i') }}</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Sektori i slobodna mesta</h3>
                <table class="w-full text-sm mb-6">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2">Sektor</th>
                            <th>Cena</th>
                            <th>Kapacitet</th>
                            <th>Slobodno</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($game->sectors as $sector)
                            <tr class="border-b">
                                <td class="py-2 font-medium">{{ $sector->name }}</td>
                                <td>{{ number_format($sector->price, 0, ',', '.') }} RSD</td>
                                <td>{{ $sector->capacity }}</td>
                                <td>
                                    @if ($sector->availableSeats() > 0)
                                        {{ $sector->availableSeats() }}
                                    @else
                                        <span class="text-red-600 font-semibold">Rasprodato</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($game->hasStarted())
                    <p class="text-red-600">Prodaja karata za ovu utakmicu je završena.</p>
                @else
                    <form method="POST" action="{{ route('shop.buy', $game) }}" class="flex flex-wrap items-end gap-4">
                        @csrf
                        <div>
                            <x-input-label for="sector_id" value="Sektor" />
                            <select id="sector_id" name="sector_id" class="mt-1 border-gray-300 rounded-md shadow-sm">
                                @foreach ($game->sectors as $sector)
                                    <option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id) @disabled($sector->availableSeats() === 0)>
                                        {{ $sector->name }} ({{ number_format($sector->price, 0, ',', '.') }} RSD)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="quantity" value="Broj karata (najviše {{ $maxTickets }})" />
                            <x-text-input id="quantity" name="quantity" type="number" min="1" max="{{ $maxTickets }}" value="{{ old('quantity', 1) }}" class="mt-1 w-28" />
                        </div>
                        <x-primary-button>Rezerviši karte</x-primary-button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
