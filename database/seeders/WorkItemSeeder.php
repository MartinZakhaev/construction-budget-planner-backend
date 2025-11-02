<?php

namespace Database\Seeders;

use App\Models\WorkDivision;
use App\Models\WorkItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = WorkDivision::pluck('id', 'code');

        $items = [
            // Persiapan
            [
                'division_code' => 'PREP',
                'code' => 'PREP-001',
                'name' => 'Pembersihan lahan',
                'description' => 'Membersihkan semak, sampah, dan material sisa.'
            ],
            [
                'division_code' => 'PREP',
                'code' => 'PREP-002',
                'name' => 'Bouwplank',
                'description' => 'Pembuatan bouwplank awal.'
            ],

            // Struktur
            [
                'division_code' => 'STR',
                'code' => 'STR-001',
                'name' => 'Galian tanah pondasi',
                'description' => 'Galian tanah lebar 60cm kedalaman 1m.'
            ],
            [
                'division_code' => 'STR',
                'code' => 'STR-002',
                'name' => 'Urugan pasir bawah pondasi',
                'description' => 'Urugan pasir setebal 10cm.'
            ],
            [
                'division_code' => 'STR',
                'code' => 'STR-003',
                'name' => 'Pondasi batu kali',
                'description' => 'Pondasi batu kali 1:4.'
            ],

            // Arsitektur
            [
                'division_code' => 'ARS',
                'code' => 'ARS-001',
                'name' => 'Pasangan dinding bata merah',
                'description' => 'Dinding pasangan bata tebal 1/2 bata.'
            ],
            [
                'division_code' => 'ARS',
                'code' => 'ARS-002',
                'name' => 'Plester aci',
                'description' => 'Plester dan aci dinding.'
            ],

            // MEP
            [
                'division_code' => 'MEP',
                'code' => 'MEP-001',
                'name' => 'Instalasi pipa air bersih',
                'description' => 'Pemasangan pipa air bersih ke titik-titik service.'
            ],
            [
                'division_code' => 'MEP',
                'code' => 'MEP-002',
                'name' => 'Instalasi listrik dasar',
                'description' => 'Pemasangan jalur listrik dasar dan stop kontak.'
            ],
        ];

        foreach ($items as $item) {
            $divisionId = $divisions[$item['division_code']] ?? null;
            if (! $divisionId) {
                continue;
            }

            WorkItem::updateOrCreate(
                ['code' => $item['code']],
                [
                    'work_division_id' => $divisionId,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
