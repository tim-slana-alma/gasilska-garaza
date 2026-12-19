<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            ['GVC-1', 'MAN TGM 18.320', 'MB GG-101', 2021, 'ready'],
            ['GVM-1', 'Volkswagen Transporter', 'MB GG-102', 2019, 'ready'],
            ['GVV-1', 'Iveco Daily 4×4', 'MB GG-103', 2016, 'maintenance'],
            ['PV-1', 'Škoda Kodiaq', 'MB GG-104', 2023, 'ready'],
        ];

        foreach ($vehicles as [$sign, $name, $plate, $year, $status]) {
            Vehicle::firstOrCreate(['call_sign' => $sign], [
                'name' => $name, 'registration' => $plate, 'year' => $year, 'status' => $status,
            ]);
        }
    }
}
