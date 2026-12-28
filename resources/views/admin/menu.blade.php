<div class="mb-6 flex flex-wrap gap-2 text-sm">
    @foreach (['games' => 'Utakmice', 'sectors' => 'Sektori', 'orders' => 'Porudžbine', 'tickets' => 'Karte'] as $route => $label)
        <a href="{{ route($route.'.index') }}"
           class="rounded-md px-3 py-1.5 {{ request()->routeIs($route.'.*') ? 'bg-gray-800 text-white' : 'bg-white text-gray-700 border' }}">{{ $label }}</a>
    @endforeach
</div>
