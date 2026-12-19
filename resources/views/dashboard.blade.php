@extends('layout')
@section('title', 'Pregled garaže')
@section('content')
<div class="heading">
    <h1>Pregled garaže</h1>
    <span class="date"><x-icon name="date"/>{{ today()->translatedFormat('j. F Y') }}</span>
</div>
<section class="metrics panel" aria-label="Skupni podatki">
    <div class="metric fleet">
        <div><p>Vozila v uporabi</p><strong>{{ $readyCount }} <span>/ {{ $vehicleCount }}</span></strong></div>
        <img src="{{ asset('avtocisterna.svg') }}" width="144" height="74" alt="">
    </div>
    <div class="metric">
        <div><p>Opravljeni servisi</p><strong>{{ $serviceCount }}</strong></div>
        <span class="symbol"><x-icon name="wrench"/></span>
    </div>
    <div class="metric">
        <div><p>Skupni stroški</p><strong>{{ number_format($totalCost, 2, ',', '.') }} €</strong></div>
        <span class="symbol money"><x-icon name="euro"/></span>
    </div>
</section>
<div class="overview">
    <section class="panel">
        <div class="section-title"><h2>Zadnji servisi</h2><a class="link" href="{{ route('services.index') }}">Vsi servisi <x-icon name="arrow"/></a></div>
        @include('partials.services')
    </section>
    <section class="panel">
        <div class="section-title"><h2>Vozni park</h2><a class="link" href="{{ route('vehicles.index') }}">Vsa vozila <x-icon name="arrow"/></a></div>
        @forelse($vehicles as $vehicle)
            <a class="row vehicle" href="{{ route('vehicles.show', $vehicle) }}">
                <span class="stack"><b>{{ $vehicle->call_sign }}</b><small>{{ $vehicle->name }}</small></span>
                @include('partials.status')
            </a>
        @empty
            <p class="empty">Dodaj prvo vozilo, da boš lahko vpisal servis.</p>
        @endforelse
        <div class="add"><a class="button" href="{{ route('vehicles.create') }}"><x-icon name="plus"/>Dodaj vozilo</a></div>
    </section>
</div>
@endsection
