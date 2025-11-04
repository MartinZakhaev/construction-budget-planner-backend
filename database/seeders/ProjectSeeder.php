<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Project;
use App\Models\ProjectDivision;
use App\Models\ProjectTask;
use App\Models\ProjectTaskMaterial;
use App\Models\ProjectTaskTool;
use App\Models\Tool;
use App\Models\Unit;
use App\Models\User;
use App\Models\WorkDivision;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1) user dummy
        $user = User::first() ?? User::factory()->create([
            'name' => 'Demo Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // 2) project dummy
        $project = Project::updateOrCreate(
            ['code' => 'PRJ-2025-0001'],
            [
                'user_id' => $user->id,
                'name' => 'Proyek Rumah Tinggal 2 Lantai',
                'description' => 'Project sample untuk testing RAB.',
                'location' => 'Bandung',
                'markup_percent' => 10,
            ]
        );

        $units = Unit::pluck('code', 'id'); // not super needed, but just in case

        // 3) ambil semua divisi & items master
        $workDivisions = WorkDivision::with(['workItems' => function ($q) {
            $q->where('is_active', true);
        }])->where('is_active', true)->get();

        $orderDivision = 1;

        foreach ($workDivisions as $wd) {
            // 3a) buat division di project (snapshot)
            $projectDivision = ProjectDivision::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'name' => $wd->name,
                ],
                [
                    'work_division_id' => $wd->id,
                    'order' => $orderDivision++,
                ]
            );

            $orderTask = 1;

            foreach ($wd->workItems as $wi) {
                // misal default quantity = 1
                $projectTask = ProjectTask::updateOrCreate(
                    [
                        'project_division_id' => $projectDivision->id,
                        'name' => $wi->name,
                    ],
                    [
                        'work_item_id' => $wi->id,
                        'description' => $wi->description,
                        'quantity' => 1,
                        'unit_id' => null,
                        'unit_price' => 0,
                        'total_price' => 0,
                        'order' => $orderTask++,
                    ]
                );

                // 4) tempelin beberapa material default
                $materialCandidates = Material::inRandomOrder()->take(2)->get();

                $totalTask = 0;

                foreach ($materialCandidates as $mat) {
                    $qty = mt_rand(50, 500) / 100; // Random float between 0.5 and 5
                    $rowTotal = $qty * $mat->base_price;

                    ProjectTaskMaterial::updateOrCreate(
                        [
                            'project_task_id' => $projectTask->id,
                            'material_id' => $mat->id,
                        ],
                        [
                            'material_name' => $mat->name,
                            'material_code' => $mat->code,
                            'unit_name' => optional($mat->unit)->code,
                            'quantity' => $qty,
                            'unit_price' => $mat->base_price,
                            'total_price' => $rowTotal,
                        ]
                    );

                    $totalTask += $rowTotal;
                }

                // 5) tempelin 1 alat
                $tool = Tool::inRandomOrder()->first();
                if ($tool) {
                    $toolQty = 1;
                    $toolTotal = $toolQty * $tool->base_price;

                    ProjectTaskTool::updateOrCreate(
                        [
                            'project_task_id' => $projectTask->id,
                            'tool_id' => $tool->id,
                        ],
                        [
                            'tool_name' => $tool->name,
                            'tool_code' => $tool->code,
                            'unit_name' => optional($tool->unit)->code,
                            'quantity' => $toolQty,
                            'unit_price' => $tool->base_price,
                            'total_price' => $toolTotal,
                        ]
                    );

                    $totalTask += $toolTotal;
                }

                // 6) update harga di task (unit price = total karena qty=1)
                $projectTask->update([
                    'unit_price' => $totalTask,
                    'total_price' => $totalTask * $projectTask->quantity,
                ]);
            }
        }
    }
}
