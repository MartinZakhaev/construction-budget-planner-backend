<?php

namespace App\Filament\Resources\ProjectTaskMaterials\Pages;

use App\Filament\Resources\ProjectTaskMaterials\ProjectTaskMaterialResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProjectTaskMaterial extends ViewRecord
{
    protected static string $resource = ProjectTaskMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
