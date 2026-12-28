    <div class="mb-4">
        <x-input-label for="order_id" value="Porudžbina" />
        <select id="order_id" name="order_id" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach (\App\Models\Order::with('user')->orderByDesc('id')->get()->mapWithKeys(fn ($o) => [$o->id => '#'.$o->id.' - '.$o->user->name]) as $value => $text)
                <option value="{{ $value }}" @selected((string) old('order_id', isset($ticket) ? $ticket->order_id : '') === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('order_id')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="sector_id" value="Sektor" />
        <select id="sector_id" name="sector_id" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach (\App\Models\Sector::with('game')->get()->mapWithKeys(fn ($s) => [$s->id => $s->game->title().' / '.$s->name]) as $value => $text)
                <option value="{{ $value }}" @selected((string) old('sector_id', isset($ticket) ? $ticket->sector_id : '') === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('sector_id')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="code" value="Šifra" />
        <x-text-input id="code" name="code" type="text" class="mt-1 w-full" value="{{ old('code', isset($ticket) ? $ticket->code : '') }}" />
        <x-input-error :messages="$errors->get('code')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="price" value="Cena (RSD)" />
        <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 w-full" value="{{ old('price', isset($ticket) ? $ticket->price : '') }}" />
        <x-input-error :messages="$errors->get('price')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach (collect(\App\Models\Ticket::STATUSES)->mapWithKeys(fn ($s) => [$s => $s]) as $value => $text)
                <option value="{{ $value }}" @selected((string) old('status', isset($ticket) ? $ticket->status : '') === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="used_at" value="Iskorišćena u" />
        <x-text-input id="used_at" name="used_at" type="datetime-local" class="mt-1 w-full" value="{{ old('used_at', isset($ticket) && $ticket->used_at ? $ticket->used_at->format('Y-m-d\\TH:i') : '') }}" />
        <x-input-error :messages="$errors->get('used_at')" class="mt-1" />
    </div>
