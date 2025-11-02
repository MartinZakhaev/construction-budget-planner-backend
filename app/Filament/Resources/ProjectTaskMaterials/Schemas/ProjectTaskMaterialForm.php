<?php

namespace App\Filament\Resources\ProjectTaskMaterials\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectTaskMaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_task_id')
                    ->required()
                    ->numeric(),
                TextInput::make('material_id')
                    ->numeric(),
                TextInput::make('material_name')
                    ->required(),
                TextInput::make('material_code'),
                TextInput::make('unit_name'),
                TextInput::make('quantity')
                    ->required()
                    ->numeric(),
                TextInput::make('unit_price')
                    ->required()
                    ->numeric(),
                TextInput::make('total_price')
                    ->required()
                    ->numeric(),
            ]);
    }
}
