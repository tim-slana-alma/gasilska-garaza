@extends('layout')
@section('title', 'Servisi')
@section('content')
<div class="heading"><h1>Servisi</h1></div>
<section class="panel">
    <form class="filter" method="GET" action="{{ route('services.index') }}">
        <select name="vehicle_id" aria-label="Filtriraj po vozilu">
            <option value="">Vsa vozila</option>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" @selected($vehicleId === $vehicle->id)>{{ $vehicle->call_sign }} · {{ $vehicle->name }}</option>
            @endforeach
        </select>
        <button class="button">Prikaži</button>
        @if($vehicleId) <a class="link" href="{{ route('services.index') }}">Počisti</a> @endif
    </form>
    @include('partials.services')
    @include('partials.pager', ['items' => $services])
</section>
@endsection
