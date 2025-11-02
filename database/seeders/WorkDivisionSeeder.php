<?php

namespace Database\Seeders;

use App\Models\WorkDivision;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkDivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            ['code' => 'PREP', 'name' => 'Pekerjaan Persiapan'],
            ['code' => 'STR',  'name' => 'Pekerjaan Struktur'],
            ['code' => 'ARS',  'name' => 'Pekerjaan Arsitektur'],
            ['code' => 'MEP',  'name' => 'Pekerjaan MEP'],
        ];

        foreach ($divisions as $d) {
            WorkDivision::updateOrCreate(
                ['code' => $d['code']],
                [
                    'name' => $d['name'],
                    'description' => $d['name'],
                    'is_active' => true,
                ]
            );
        }
    }
}
