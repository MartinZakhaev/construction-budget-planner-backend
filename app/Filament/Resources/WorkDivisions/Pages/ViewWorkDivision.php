<?php

namespace App\Filament\Resources\WorkDivisions\Pages;

use App\Filament\Resources\WorkDivisions\WorkDivisionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWorkDivision extends ViewRecord
{
    protected static string $resource = WorkDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
