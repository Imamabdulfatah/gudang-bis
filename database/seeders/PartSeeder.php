<?php

namespace Database\Seeders;

use App\Models\Part;
use Illuminate\Database\Seeder;

class PartSeeder extends Seeder
{
    public function run(): void
    {
        $parts = [
            [
                'sku' => 'SKU-001',
                'name' => 'Kampas Rem Depan (Bendix)',
                'category' => 'Brake System',
                'stock' => 12,
                'min_stock' => 10,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'SKU-002',
                'name' => 'Kampas Rem Belakang (Jurid)',
                'category' => 'Brake System',
                'stock' => 3,
                'min_stock' => 8,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'SKU-003',
                'name' => 'Filter Oli Scania K360',
                'category' => 'Engine Parts',
                'stock' => 1,
                'min_stock' => 5,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'SKU-004',
                'name' => 'Baut Roda Heavy Duty',
                'category' => 'Chassis',
                'stock' => 45,
                'min_stock' => 20,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'SKU-005',
                'name' => 'Lampu LED Running (Blue)',
                'category' => 'Electrical',
                'stock' => 8,
                'min_stock' => 4,
                'unit' => 'set',
            ],
        ];

        foreach ($parts as $part) {
            Part::updateOrCreate(['sku' => $part['sku']], $part);
        }
    }
}
