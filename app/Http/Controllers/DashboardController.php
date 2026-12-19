<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'vehicleCount' => Vehicle::count(),
            'readyCount' => Vehicle::where('status', 'ready')->count(),
            'serviceCount' => Service::count(),
            'totalCost' => Service::sum('cost'),
            'vehicles' => Vehicle::orderBy('call_sign')->limit(4)->get(),
            'services' => Service::with('vehicle')
                ->latest('serviced_at')->latest('id')->limit(5)->get(),
        ]);
    }
}
