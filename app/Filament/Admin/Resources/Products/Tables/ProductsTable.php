<?php

namespace App\Filament\Admin\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->searchable()->sortable(),
                ImageColumn::make('image')
                    ->label('Foto')
                    ->getStateUsing(function ($record) {
                        return $record->image;
                    })
                    ->disk('public')
                    ->rounded()
                    ->size(50),
                TextColumn::make('name')->label('Produto')->searchable()->sortable(),
                TextColumn::make('description')->label('Descrição')->searchable()->sortable(),
                TextColumn::make('price')->label('Preço')->searchable()->sortable(),
                TextColumn::make('quantity')->label('Quantidade')->searchable()->sortable(),
                TextColumn::make('store.name')->label('Loja')->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
