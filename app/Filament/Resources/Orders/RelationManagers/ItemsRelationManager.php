<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.name')
            ->searchable(false)
            ->paginated(false)
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product'),
                TextColumn::make('quantity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('price')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('subtotal')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->sortable(),
            ]);
    }
}
