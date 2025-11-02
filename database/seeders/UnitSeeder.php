<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['code' => 'm',   'name' => 'Meter'],
            ['code' => 'm2',  'name' => 'Meter Persegi'],
            ['code' => 'm3',  'name' => 'Meter Kubik'],
            ['code' => 'ls',  'name' => 'Lumpsum'],
            ['code' => 'unit','name' => 'Unit'],
            ['code' => 'OH',  'name' => 'Orang Hari'],
            ['code' => 'jam', 'name' => 'Jam Kerja'],
        ];

        foreach ($units as $u) {
            Unit::updateOrCreate(
                ['code' => $u['code']],
                ['name' => $u['name'], 'is_active' => true]
            );
        }
    }
}
