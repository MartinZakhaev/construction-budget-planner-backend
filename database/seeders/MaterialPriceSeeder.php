<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\MaterialPrice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaterialPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $today = now()->toDateString();

        $materials = Material::all();

        foreach ($materials as $material) {
            MaterialPrice::updateOrCreate(
                [
                    'material_id' => $material->id,
                    'effective_date' => $today,
                ],
                [
                    'price' => $material->base_price,
                ]
            );
        }
    }
}
