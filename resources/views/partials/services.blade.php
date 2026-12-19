<div class="rows">
    @forelse($services as $item)
        <a class="service row" href="{{ route('services.show', $item) }}">
            <span class="stack"><b>{{ $item->title }}</b><small>{{ $item->serviced_at->format('d. m. Y') }}</small></span>
            @if($showVehicle ?? true)<span class="tag">{{ $item->vehicle->call_sign }}</span>@endif
            <strong class="cost">{{ number_format($item->cost, 2, ',', '.') }} €</strong><x-icon name="right"/>
        </a>
    @empty
        <p class="empty">Ni vpisanih servisov.</p>
    @endforelse
</div>
