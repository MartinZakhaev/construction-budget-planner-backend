<?php

namespace App\Filament\Resources\ProjectTaskTools\Pages;

use App\Filament\Resources\ProjectTaskTools\ProjectTaskToolResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProjectTaskTools extends ListRecords
{
    protected static string $resource = ProjectTaskToolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
