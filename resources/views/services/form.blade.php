@extends('layout')
@section('title', $service->exists ? 'Uredi servis' : 'Nov servis')
@section('content')
@php($back = $service->exists ? route('services.show', $service) : route('services.index'))
<div class="narrow">
    <a class="back" href="{{ $back }}"><x-icon name="back"/>Nazaj</a>
    <div class="heading"><h1>@yield('title')</h1></div>
    @if($vehicles->isEmpty())
        <div class="panel empty">Za prvi servis potrebuješ vozilo. <a class="link" href="{{ route('vehicles.create') }}">Dodaj vozilo <x-icon name="arrow"/></a></div>
    @else
        <form class="panel fields" method="POST" action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}">
            @csrf
            @if($service->exists) @method('PUT') @endif
            <label class="full">Vozilo
                <select required name="vehicle_id">
                    <option value="">Izberi vozilo</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $service->vehicle_id) == $vehicle->id)>{{ $vehicle->call_sign }} · {{ $vehicle->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="full">Opis posega
                <input name="title" required maxlength="120" placeholder="Menjava olja in filtrov" value="{{ old('title', $service->title) }}">
            </label>
            <label>Datum servisa
                <input type="date" name="serviced_at" required min="1900-01-01" max="{{ today()->toDateString() }}" value="{{ old('serviced_at', ($service->serviced_at ?? today())->toDateString()) }}">
            </label>
            <label>Strošek (€)
                <input name="cost" required inputmode="decimal" maxlength="11" placeholder="0,00" value="{{ old('cost', str_replace('.', ',', $service->cost ?? '')) }}">
            </label>
            <label class="full">Izvajalec <span>(neobvezno)</span>
                <input name="workshop" maxlength="100" value="{{ old('workshop', $service->workshop) }}">
            </label>
            <label class="full">Opombe <span>(neobvezno)</span>
                <textarea name="notes" rows="3" maxlength="2000">{{ old('notes', $service->notes) }}</textarea>
            </label>
            <div class="full actions">
                <a class="button" href="{{ $back }}">Prekliči</a>
                <button class="button primary">Shrani servis</button>
            </div>
        </form>
    @endif
</div>
@endsection
