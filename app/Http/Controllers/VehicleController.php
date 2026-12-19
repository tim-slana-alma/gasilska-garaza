<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $query = trim((string) $request->input('q'));
        $vehicles = Vehicle::withCount('services')->orderBy('call_sign');

        if ($query !== '') {
            $vehicles->where('name', 'like', "%{$query}%")
                ->orWhere('call_sign', 'like', "%{$query}%")
                ->orWhere('registration', 'like', "%{$query}%");
        }

        return view('vehicles.index', [
            'vehicles' => $vehicles->paginate(10)->withQueryString(),
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('vehicles.form', ['vehicle' => new Vehicle()]);
    }

    public function store(VehicleRequest $request): RedirectResponse
    {
        $vehicle = Vehicle::create($request->validated());

        return to_route('vehicles.show', $vehicle)->with('success', 'Vozilo je dodano.');
    }

    public function show(Vehicle $vehicle): View
    {
        return view('vehicles.show', [
            'vehicle' => $vehicle,
            'totalCost' => $vehicle->services()->sum('cost'),
            'services' => $vehicle->services()->latest('serviced_at')->latest('id')->paginate(10),
        ]);
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('vehicles.form', ['vehicle' => $vehicle]);
    }

    public function update(VehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());

        return to_route('vehicles.show', $vehicle)->with('success', 'Vozilo je posodobljeno.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->services()->exists()) {
            return to_route('vehicles.show', $vehicle)
                ->with('error', 'Vozilo ima servisne zapise. Pred brisanjem jih odstrani ali prestavi.');
        }

        $vehicle->delete();

        return to_route('vehicles.index')->with('success', 'Vozilo je izbrisano.');
    }
}
