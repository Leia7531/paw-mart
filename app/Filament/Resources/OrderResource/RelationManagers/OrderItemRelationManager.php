<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Resources\Table;

class OrderItemRelationManager extends RelationManager
{
    protected static string $relationship = 'orderItems'; // Matches method on Order model

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')->label('Product Name'),
                Tables\Columns\TextColumn::make('quantity'),
                Tables\Columns\TextColumn::make('unit_price')->label('Unit Price'),
            ])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}