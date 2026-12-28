    <div class="mb-4">
        <x-input-label for="game_id" value="Utakmica" />
        <select id="game_id" name="game_id" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach (\App\Models\Game::orderBy('starts_at')->get()->mapWithKeys(fn ($g) => [$g->id => $g->title().' ('.$g->starts_at->format('d.m.Y.').')']) as $value => $text)
                <option value="{{ $value }}" @selected((string) old('game_id', isset($sector) ? $sector->game_id : '') === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('game_id')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="name" value="Naziv" />
        <x-text-input id="name" name="name" type="text" class="mt-1 w-full" value="{{ old('name', isset($sector) ? $sector->name : '') }}" />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="capacity" value="Kapacitet" />
        <x-text-input id="capacity" name="capacity" type="number" class="mt-1 w-full" value="{{ old('capacity', isset($sector) ? $sector->capacity : '') }}" />
        <x-input-error :messages="$errors->get('capacity')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="price" value="Cena (RSD)" />
        <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 w-full" value="{{ old('price', isset($sector) ? $sector->price : '') }}" />
        <x-input-error :messages="$errors->get('price')" class="mt-1" />
    </div>
