@extends('layout')
@section('title', $vehicle->call_sign)
@section('content')
<a class="back" href="{{ route('vehicles.index') }}"><x-icon name="back"/>Vsa vozila</a>
<div class="heading">
    <h1>{{ $vehicle->call_sign }}</h1>
    <div class="actions">
        <a class="button" href="{{ route('vehicles.edit', $vehicle) }}"><x-icon name="edit"/>Uredi</a>
        <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Želiš izbrisati to vozilo?')">
            @csrf
            @method('DELETE')
            <button class="button danger"><x-icon name="delete"/>Izbriši</button>
        </form>
    </div>
</div>
<dl class="panel data">
    <div><dt>Znamka in model</dt><dd>{{ $vehicle->name }}</dd></div>
    <div><dt>Registrska oznaka</dt><dd>{{ $vehicle->registration }}</dd></div>
    <div><dt>Letnik</dt><dd>{{ $vehicle->year }}</dd></div>
    <div><dt>Stanje</dt><dd>@include('partials.status')</dd></div>
</dl>
<section class="panel">
    <div class="section-title">
        <div class="stack"><h2>Servisna zgodovina</h2><small>Skupaj {{ number_format($totalCost, 2, ',', '.') }} €</small></div>
        <a class="link" href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}"><x-icon name="plus"/>Dodaj servis</a>
    </div>
    @include('partials.services', ['showVehicle' => false])
    @include('partials.pager', ['items' => $services])
</section>
@endsection
