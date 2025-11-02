<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\ToolPrice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ToolPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $today = now()->toDateString();

        $tools = Tool::all();

        foreach ($tools as $tool) {
            ToolPrice::updateOrCreate(
                [
                    'tool_id' => $tool->id,
                    'effective_date' => $today,
                ],
                [
                    'price' => $tool->base_price,
                ]
            );
        }
    }
}
