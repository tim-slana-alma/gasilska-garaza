<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Izmišljeni podatki za predstavitev. Zadnje vozilo nima servisov.
        $services = [
            ['GVC-1', 'Pregled gasilske črpalke', 2, '245.00', 'Hidravlika Sever', 'Preizkus delovanja in menjava tesnila.'],
            ['GVM-1', 'Menjava olja in filtrov', 5, '182.50', 'Avtoservis Most', null],
            ['GVV-1', 'Diagnostika zavor', 9, '75.00', 'Avtoservis Most', 'Vozilo čaka na nadomestne dele.'],
            ['GVC-1', 'Menjava pnevmatik', 18, '1240.00', 'Vulkanizerstvo Gaj', null],
            ['GVM-1', 'Redni letni servis', 32, '328.90', 'Avtoservis Most', null],
            ['GVV-1', 'Menjava akumulatorja', 48, '195.00', 'Avtoelektrika Vrh', null],
            ['GVC-1', 'Pregled svetlobne signalizacije', 64, '92.00', 'Avtoelektrika Vrh', null],
        ];

        foreach ($services as [$sign, $title, $daysAgo, $cost, $workshop, $notes]) {
            $vehicle = Vehicle::where('call_sign', $sign)->firstOrFail();
            $vehicle->services()->firstOrCreate(['title' => $title], [
                'serviced_at' => today()->subDays($daysAgo),
                'cost' => $cost, 'workshop' => $workshop, 'notes' => $notes,
            ]);
        }
    }
}
