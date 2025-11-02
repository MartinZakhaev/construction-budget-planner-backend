<?php

namespace App\Filament\Resources\ProjectTaskTools;

use App\Filament\Resources\ProjectTaskTools\Pages\CreateProjectTaskTool;
use App\Filament\Resources\ProjectTaskTools\Pages\EditProjectTaskTool;
use App\Filament\Resources\ProjectTaskTools\Pages\ListProjectTaskTools;
use App\Filament\Resources\ProjectTaskTools\Pages\ViewProjectTaskTool;
use App\Filament\Resources\ProjectTaskTools\Schemas\ProjectTaskToolForm;
use App\Filament\Resources\ProjectTaskTools\Schemas\ProjectTaskToolInfolist;
use App\Filament\Resources\ProjectTaskTools\Tables\ProjectTaskToolsTable;
use App\Models\ProjectTaskTool;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProjectTaskToolResource extends Resource
{
    protected static ?string $model = ProjectTaskTool::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProjectTaskToolForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProjectTaskToolInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectTaskToolsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjectTaskTools::route('/'),
            'create' => CreateProjectTaskTool::route('/create'),
            'view' => ViewProjectTaskTool::route('/{record}'),
            'edit' => EditProjectTaskTool::route('/{record}/edit'),
        ];
    }
}
