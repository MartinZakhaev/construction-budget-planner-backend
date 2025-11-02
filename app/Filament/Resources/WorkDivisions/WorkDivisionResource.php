<?php

namespace App\Filament\Resources\WorkDivisions;

use App\Filament\Resources\WorkDivisions\Pages\CreateWorkDivision;
use App\Filament\Resources\WorkDivisions\Pages\EditWorkDivision;
use App\Filament\Resources\WorkDivisions\Pages\ListWorkDivisions;
use App\Filament\Resources\WorkDivisions\Pages\ViewWorkDivision;
use App\Filament\Resources\WorkDivisions\Schemas\WorkDivisionForm;
use App\Filament\Resources\WorkDivisions\Schemas\WorkDivisionInfolist;
use App\Filament\Resources\WorkDivisions\Tables\WorkDivisionsTable;
use App\Models\WorkDivision;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WorkDivisionResource extends Resource
{
    protected static ?string $model = WorkDivision::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return WorkDivisionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WorkDivisionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkDivisionsTable::configure($table);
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
            'index' => ListWorkDivisions::route('/'),
            'create' => CreateWorkDivision::route('/create'),
            'view' => ViewWorkDivision::route('/{record}'),
            'edit' => EditWorkDivision::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
