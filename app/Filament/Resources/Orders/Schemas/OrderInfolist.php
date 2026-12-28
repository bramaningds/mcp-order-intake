<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('id')
                            ->label('Order #'),
                        TextEntry::make('ordered_at')
                            ->dateTime(),
                        TextEntry::make('total')
                            ->money('IDR', locale: 'id', decimalPlaces: 0),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
                Section::make('Customer')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('customer.name')
                            ->label('Name'),
                        TextEntry::make('customer.phone')
                            ->label('Phone')
                            ->placeholder('-'),
                        TextEntry::make('customer.email')
                            ->label('Email')
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
