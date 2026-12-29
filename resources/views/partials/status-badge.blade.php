@php
    use App\Models\Order;
    use App\Models\Ticket;

    $colors = [
        Order::STATUS_KREIRANA => 'bg-yellow-100 text-yellow-800',
        Ticket::STATUS_REZERVISANA => 'bg-yellow-100 text-yellow-800',
        Ticket::STATUS_PLACENA => 'bg-green-100 text-green-800',
        Ticket::STATUS_ISKORISCENA => 'bg-gray-200 text-gray-700',
        Ticket::STATUS_OTKAZANA => 'bg-red-100 text-red-800',
    ];
    $labels = Order::STATUS_LABELS + Ticket::STATUS_LABELS;
@endphp
<span class="inline-block rounded-full px-2 py-0.5 text-xs font-semibold {{ $colors[$status] ?? 'bg-gray-100 text-gray-800' }}">
    {{ $labels[$status] ?? $status }}
</span>
