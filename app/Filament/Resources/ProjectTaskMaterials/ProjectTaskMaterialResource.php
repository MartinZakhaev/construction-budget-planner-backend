<?php

namespace App\Filament\Resources\ProjectTaskMaterials;

use App\Filament\Resources\ProjectTaskMaterials\Pages\CreateProjectTaskMaterial;
use App\Filament\Resources\ProjectTaskMaterials\Pages\EditProjectTaskMaterial;
use App\Filament\Resources\ProjectTaskMaterials\Pages\ListProjectTaskMaterials;
use App\Filament\Resources\ProjectTaskMaterials\Pages\ViewProjectTaskMaterial;
use App\Filament\Resources\ProjectTaskMaterials\Schemas\ProjectTaskMaterialForm;
use App\Filament\Resources\ProjectTaskMaterials\Schemas\ProjectTaskMaterialInfolist;
use App\Filament\Resources\ProjectTaskMaterials\Tables\ProjectTaskMaterialsTable;
use App\Models\ProjectTaskMaterial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProjectTaskMaterialResource extends Resource
{
    protected static ?string $model = ProjectTaskMaterial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProjectTaskMaterialForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProjectTaskMaterialInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectTaskMaterialsTable::configure($table);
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
            'index' => ListProjectTaskMaterials::route('/'),
            'create' => CreateProjectTaskMaterial::route('/create'),
            'view' => ViewProjectTaskMaterial::route('/{record}'),
            'edit' => EditProjectTaskMaterial::route('/{record}/edit'),
        ];
    }
}
