<?php

namespace App\Filament\Resources\ProjectTaskMaterials\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjectTaskMaterialInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('project_task_id')
                    ->numeric(),
                TextEntry::make('material_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('material_name'),
                TextEntry::make('material_code')
                    ->placeholder('-'),
                TextEntry::make('unit_name')
                    ->placeholder('-'),
                TextEntry::make('quantity')
                    ->numeric(),
                TextEntry::make('unit_price')
                    ->numeric(),
                TextEntry::make('total_price')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
