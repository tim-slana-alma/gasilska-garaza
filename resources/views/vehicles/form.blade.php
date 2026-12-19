@extends('layout')
@section('title', $vehicle->exists ? 'Uredi vozilo' : 'Novo vozilo')
@section('content')
@php($back = $vehicle->exists ? route('vehicles.show', $vehicle) : route('vehicles.index'))
<div class="narrow">
    <a class="back" href="{{ $back }}"><x-icon name="back"/>Nazaj</a>
    <div class="heading"><h1>@yield('title')</h1></div>
    <form class="panel fields" method="POST" action="{{ $vehicle->exists ? route('vehicles.update', $vehicle) : route('vehicles.store') }}">
        @csrf
        @if($vehicle->exists) @method('PUT') @endif
        <label>Oznaka vozila
            <input name="call_sign" required maxlength="25" placeholder="GVC-1" value="{{ old('call_sign', $vehicle->call_sign) }}">
        </label>
        <label>Registrska oznaka
            <input name="registration" required maxlength="20" placeholder="MB GG-101" value="{{ old('registration', $vehicle->registration) }}">
        </label>
        <label class="full">Znamka in model
            <input name="name" required maxlength="100" placeholder="MAN TGM 18.320" value="{{ old('name', $vehicle->name) }}">
        </label>
        <label>Letnik
            <input name="year" type="number" min="1900" max="{{ today()->year }}" required value="{{ old('year', $vehicle->year) }}">
        </label>
        <label>Stanje
            <select name="status" required>
                @foreach(\App\Models\Vehicle::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $vehicle->status) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="full actions">
            <a class="button" href="{{ $back }}">Prekliči</a>
            <button class="button primary">Shrani vozilo</button>
        </div>
    </form>
</div>
@endsection
