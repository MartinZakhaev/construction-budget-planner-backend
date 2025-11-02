<?php

namespace App\Filament\Resources\ProjectTaskTools\Pages;

use App\Filament\Resources\ProjectTaskTools\ProjectTaskToolResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProjectTaskTool extends ViewRecord
{
    protected static string $resource = ProjectTaskToolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
