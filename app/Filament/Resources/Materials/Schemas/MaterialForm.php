<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Select::make('type')
                    ->options(['material' => 'Material', 'labor' => 'Labor', 'consumable' => 'Consumable'])
                    ->default('material')
                    ->required(),
                Select::make('unit_id')
                    ->label('Unit')
                    ->relationship(name: 'unit', titleAttribute: 'code')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('base_price')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
