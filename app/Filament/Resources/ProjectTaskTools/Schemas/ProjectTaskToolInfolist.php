<?php

namespace App\Filament\Resources\ProjectTaskTools\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjectTaskToolInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('project_task_id')
                    ->numeric(),
                TextEntry::make('tool_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('tool_name'),
                TextEntry::make('tool_code')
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
