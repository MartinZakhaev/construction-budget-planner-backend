<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = Unit::pluck('id', 'code');

        $tools = [
            [
                'code' => 'TL-EXCAVATOR',
                'name' => 'Excavator mini',
                'unit_code' => 'jam',
                'base_price' => 350000,
            ],
            [
                'code' => 'TL-MOLEN',
                'name' => 'Molen beton',
                'unit_code' => 'jam',
                'base_price' => 120000,
            ],
            [
                'code' => 'TL-CANGKUL',
                'name' => 'Cangkul (sewa)',
                'unit_code' => 'ls',
                'base_price' => 50000,
            ],
        ];

        foreach ($tools as $t) {
            $unitId = $units[$t['unit_code']] ?? null;
            if (! $unitId) {
                continue;
            }

            Tool::updateOrCreate(
                ['code' => $t['code']],
                [
                    'name' => $t['name'],
                    'unit_id' => $unitId,
                    'base_price' => $t['base_price'],
                    'is_active' => true,
                ]
            );
        }
    }
}
