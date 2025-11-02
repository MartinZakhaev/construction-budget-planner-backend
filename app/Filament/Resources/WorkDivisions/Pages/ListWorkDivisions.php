<?php

namespace App\Filament\Resources\WorkDivisions\Pages;

use App\Filament\Resources\WorkDivisions\WorkDivisionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWorkDivisions extends ListRecords
{
    protected static string $resource = WorkDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
