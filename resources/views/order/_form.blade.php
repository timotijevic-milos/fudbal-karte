    <div class="mb-4">
        <x-input-label for="user_id" value="Kupac" />
        <select id="user_id" name="user_id" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach (\App\Models\User::orderBy('name')->pluck('name', 'id') as $value => $text)
                <option value="{{ $value }}" @selected((string) old('user_id', isset($order) ? $order->user_id : '') === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('user_id')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach (['kreirana' => 'Kreirana', 'placena' => 'Plaćena', 'otkazana' => 'Otkazana'] as $value => $text)
                <option value="{{ $value }}" @selected((string) old('status', isset($order) ? $order->status : '') === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-1" />
    </div>
    <div class="mb-4">
        <x-input-label for="paid_at" value="Plaćeno" />
        <x-text-input id="paid_at" name="paid_at" type="datetime-local" class="mt-1 w-full" value="{{ old('paid_at', isset($order) && $order->paid_at ? $order->paid_at->format('Y-m-d\\TH:i') : '') }}" />
        <x-input-error :messages="$errors->get('paid_at')" class="mt-1" />
    </div>
