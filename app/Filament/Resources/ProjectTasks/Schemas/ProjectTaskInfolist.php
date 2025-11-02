<?php

namespace App\Filament\Resources\ProjectTasks\Schemas;

use App\Models\ProjectTask;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjectTaskInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('project_division_id')
                    ->numeric(),
                TextEntry::make('work_item_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('quantity')
                    ->numeric(),
                TextEntry::make('unit_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('unit_price')
                    ->numeric(),
                TextEntry::make('total_price')
                    ->numeric(),
                TextEntry::make('order')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (ProjectTask $record): bool => $record->trashed()),
            ]);
    }
}
