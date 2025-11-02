<?php

namespace App\Filament\Resources\ProjectTaskMaterials\Pages;

use App\Filament\Resources\ProjectTaskMaterials\ProjectTaskMaterialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProjectTaskMaterials extends ListRecords
{
    protected static string $resource = ProjectTaskMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
