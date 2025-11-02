<?php

namespace App\Filament\Resources\ProjectTaskTools\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectTaskToolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_task_id')
                    ->required()
                    ->numeric(),
                TextInput::make('tool_id')
                    ->numeric(),
                TextInput::make('tool_name')
                    ->required(),
                TextInput::make('tool_code'),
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
