<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id']]);
        $vehicleId = $request->integer('vehicle_id');
        $services = Service::with('vehicle')->latest('serviced_at')->latest('id');

        if ($vehicleId) {
            $services->where('vehicle_id', $vehicleId);
        }

        return view('services.index', [
            'services' => $services->paginate(10)->withQueryString(),
            'vehicleId' => $vehicleId,
            'vehicles' => Vehicle::orderBy('call_sign')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $service = new Service(['vehicle_id' => $request->integer('vehicle_id')]);

        return view('services.form', [
            'service' => $service,
            'vehicles' => Vehicle::orderBy('call_sign')->get(),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = Service::create($request->validated());

        return to_route('services.show', $service)->with('success', 'Servis je dodan.');
    }

    public function show(Service $service): View
    {
        return view('services.show', ['service' => $service]);
    }

    public function edit(Service $service): View
    {
        return view('services.form', [
            'service' => $service,
            'vehicles' => Vehicle::orderBy('call_sign')->get(),
        ]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($request->validated());

        return to_route('services.show', $service)->with('success', 'Servis je posodobljen.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return to_route('services.index')->with('success', 'Servis je izbrisan.');
    }
}
