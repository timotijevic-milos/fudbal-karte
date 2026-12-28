@php
    $colors = [
        'kreirana' => 'bg-yellow-100 text-yellow-800',
        'rezervisana' => 'bg-yellow-100 text-yellow-800',
        'placena' => 'bg-green-100 text-green-800',
        'iskoriscena' => 'bg-gray-200 text-gray-700',
        'otkazana' => 'bg-red-100 text-red-800',
    ];
    $labels = [
        'kreirana' => 'Kreirana',
        'rezervisana' => 'Rezervisana',
        'placena' => 'Plaćena',
        'iskoriscena' => 'Iskorišćena',
        'otkazana' => 'Otkazana',
    ];
@endphp
<span class="inline-block rounded-full px-2 py-0.5 text-xs font-semibold {{ $colors[$status] ?? 'bg-gray-100 text-gray-800' }}">
    {{ $labels[$status] ?? $status }}
</span>
