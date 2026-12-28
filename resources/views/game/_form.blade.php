    <div class="mb-4">
        <x-input-label for="home_team" value="Domaćin" />
        <x-text-input id="home_team" name="home_team" type="text" class="mt-1 w-full" value="{{ old('home_team', isset($game) ? $game->home_team : '') }}" />
        <x-input-error :messages="$errors->get('home_team')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="away_team" value="Gost" />
        <x-text-input id="away_team" name="away_team" type="text" class="mt-1 w-full" value="{{ old('away_team', isset($game) ? $game->away_team : '') }}" />
        <x-input-error :messages="$errors->get('away_team')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="stadium" value="Stadion" />
        <x-text-input id="stadium" name="stadium" type="text" class="mt-1 w-full" value="{{ old('stadium', isset($game) ? $game->stadium : '') }}" />
        <x-input-error :messages="$errors->get('stadium')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="starts_at" value="Početak" />
        <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 w-full" value="{{ old('starts_at', isset($game) && $game->starts_at ? $game->starts_at->format('Y-m-d\\TH:i') : '') }}" />
        <x-input-error :messages="$errors->get('starts_at')" class="mt-1" />
    </div>
