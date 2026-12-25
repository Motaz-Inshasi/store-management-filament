<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('اسم المنتج')
                    ->required()
                    ->minLength(2)
                    ->maxLength(100),
                Select::make('category_id')
                    ->label('الصنف')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('price')
                    ->label('السعر')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(999999.99)
                    ->prefix('₪'),
                TextInput::make('quantity')
                    ->label('الكمية')
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(1000000)
                    ->default(0),
                Textarea::make('description')
                    ->label('الوصف')
                    ->maxLength(1000)
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
