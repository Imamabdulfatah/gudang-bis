<?php

namespace Database\Seeders;

use App\Models\Bus;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $buses = [
            ['bus_number' => 'B-001', 'plate_number' => 'AD 1234 AB', 'engine_type' => 'Scania K360IB'],
            ['bus_number' => 'B-002', 'plate_number' => 'AD 5678 CD', 'engine_type' => 'Mercedes-Benz OH 1626'],
            ['bus_number' => 'B-003', 'plate_number' => 'AD 9012 EF', 'engine_type' => 'Hino RK8'],
            ['bus_number' => 'B-004', 'plate_number' => 'AD 3456 GH', 'engine_type' => 'Volvo B11R'],
            ['bus_number' => 'B-005', 'plate_number' => 'AD 7890 IJ', 'engine_type' => 'Mercedes-Benz OF 917'],
        ];

        foreach ($buses as $bus) {
            Bus::updateOrCreate(['bus_number' => $bus['bus_number']], $bus);
        }
    }
}
