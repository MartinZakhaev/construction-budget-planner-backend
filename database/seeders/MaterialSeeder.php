<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = Unit::pluck('id', 'code');

        $materials = [
            // material
            [
                'code' => 'MAT-PASIR',
                'name' => 'Pasir urug',
                'type' => 'material',
                'unit_code' => 'm3',
                'base_price' => 180000,
            ],
            [
                'code' => 'MAT-BATU',
                'name' => 'Batu belah',
                'type' => 'material',
                'unit_code' => 'm3',
                'base_price' => 200000,
            ],
            [
                'code' => 'MAT-SEMEN',
                'name' => 'Semen Portland 50kg',
                'type' => 'material',
                'unit_code' => 'unit',
                'base_price' => 75000,
            ],
            [
                'code' => 'MAT-BATA',
                'name' => 'Bata merah',
                'type' => 'material',
                'unit_code' => 'unit',
                'base_price' => 950,
            ],

            // tenaga kerja
            [
                'code' => 'LAB-KULI',
                'name' => 'Pekerja/kuli bangunan',
                'type' => 'labor',
                'unit_code' => 'OH',
                'base_price' => 120000,
            ],
            [
                'code' => 'LAB-TUKANG',
                'name' => 'Tukang bangunan',
                'type' => 'labor',
                'unit_code' => 'OH',
                'base_price' => 150000,
            ],
            [
                'code' => 'LAB-MANDOR',
                'name' => 'Mandor',
                'type' => 'labor',
                'unit_code' => 'OH',
                'base_price' => 175000,
            ],
        ];

        foreach ($materials as $m) {
            $unitId = $units[$m['unit_code']] ?? null;
            if (! $unitId) {
                continue;
            }

            Material::updateOrCreate(
                ['code' => $m['code']],
                [
                    'name' => $m['name'],
                    'type' => $m['type'],
                    'unit_id' => $unitId,
                    'base_price' => $m['base_price'],
                    'is_active' => true,
                ]
            );
        }
    }
}
