@extends('layout')
@section('title', 'Vozila')
@section('content')
<div class="heading">
    <h1>Vozila</h1>
    <a class="button primary" href="{{ route('vehicles.create') }}"><x-icon name="plus"/>Dodaj vozilo</a>
</div>
<section class="panel">
    <form class="filter" method="GET" action="{{ route('vehicles.index') }}">
        <input aria-label="Iskanje vozil" type="search" name="q" value="{{ $query }}" placeholder="Oznaka, model ali registracija" maxlength="100">
        <button class="button"><x-icon name="search"/>Išči</button>
        @if($query !== '') <a class="link" href="{{ route('vehicles.index') }}">Počisti</a> @endif
    </form>
    @forelse($vehicles as $vehicle)
        <a class="row all-vehicles" href="{{ route('vehicles.show', $vehicle) }}">
            <span class="stack"><b>{{ $vehicle->call_sign }}</b><small>{{ $vehicle->name }}</small></span>
            <span class="registration">{{ $vehicle->registration }}</span>
            <span class="count">Servisi <b>{{ $vehicle->services_count }}</b></span>
            @include('partials.status')
            <x-icon name="right"/>
        </a>
    @empty
        <p class="empty">{{ $query !== '' ? 'Nobeno vozilo ne ustreza iskanju.' : 'V evidenci še ni vozil.' }}</p>
    @endforelse
    @include('partials.pager', ['items' => $vehicles])
</section>
@endsection
