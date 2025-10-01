<?php

namespace App\Filament\Admin\Resources\Stores\Widgets;

use App\Models\Store;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class NovasLojas extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(Store::query()) 
            ->columns([
                ImageColumn::make('logo')
                    ->label('Loja')
                    ->disk('public')
                    ->rounded()
                    ->size(50),

                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Data de Criação')
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}
