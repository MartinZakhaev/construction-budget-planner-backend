<?php

namespace App\Filament\Resources\ProjectTaskTools\Pages;

use App\Filament\Resources\ProjectTaskTools\ProjectTaskToolResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProjectTaskTool extends EditRecord
{
    protected static string $resource = ProjectTaskToolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
