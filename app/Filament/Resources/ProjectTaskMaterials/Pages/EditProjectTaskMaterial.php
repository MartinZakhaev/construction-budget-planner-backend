<?php

namespace App\Filament\Resources\ProjectTaskMaterials\Pages;

use App\Filament\Resources\ProjectTaskMaterials\ProjectTaskMaterialResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProjectTaskMaterial extends EditRecord
{
    protected static string $resource = ProjectTaskMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
