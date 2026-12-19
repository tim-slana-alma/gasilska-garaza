@extends('layout')
@section('title', $service->title)
@section('content')
<a class="back" href="{{ route('services.index') }}"><x-icon name="back"/>Vsi servisi</a>
<div class="heading">
    <h1>{{ $service->title }}</h1>
    <div class="actions">
        <a class="button" href="{{ route('services.edit', $service) }}"><x-icon name="edit"/>Uredi</a>
        <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Želiš izbrisati ta servisni zapis?')">
            @csrf
            @method('DELETE')
            <button class="button danger"><x-icon name="delete"/>Izbriši</button>
        </form>
    </div>
</div>
<dl class="panel data">
    <div><dt>Vozilo</dt><dd><a class="link" href="{{ route('vehicles.show', $service->vehicle) }}">{{ $service->vehicle->call_sign }} <x-icon name="arrow"/></a></dd></div>
    <div><dt>Datum servisa</dt><dd>{{ $service->serviced_at->format('d. m. Y') }}</dd></div>
    <div><dt>Izvajalec</dt><dd>{{ $service->workshop ?? 'Ni podatka' }}</dd></div>
    <div><dt>Strošek</dt><dd>{{ number_format($service->cost, 2, ',', '.') }} €</dd></div>
    <div class="full"><dt>Opombe</dt><dd class="notes">{{ $service->notes ?? 'Ni opomb.' }}</dd></div>
</dl>
@endsection
