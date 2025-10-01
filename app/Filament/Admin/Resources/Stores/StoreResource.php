<?php

namespace App\Filament\Admin\Resources\Stores;

use App\Filament\Admin\Resources\Stores\Pages\CreateStore;
use App\Filament\Admin\Resources\Stores\Pages\EditStore;
use App\Filament\Admin\Resources\Stores\Pages\ListStores;
use App\Filament\Admin\Resources\Stores\Pages\ViewStore;
use App\Filament\Admin\Resources\Stores\Schemas\StoreForm;
use App\Filament\Admin\Resources\Stores\Schemas\StoreInfolist;
use App\Filament\Admin\Resources\Stores\Tables\StoresTable;
use Filament\Forms;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Store;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\RichEditor;

class StoreResource extends Resource
{
    protected static ?string $model = Store::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static ?string $recordTitleAttribute = 'Store';

    /*public static function form(Schema $schema): Schema
    {
        return StoreForm::configure($schema);
    }*/

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                FileUpload::make('logo')
                    ->label('Imagem da Loja')
                    ->image()
                    ->directory('stores')
                    ->disk('public')
                    ->columnSpan(2)
                    ->maxSize(1024) // 1MB
                    ->nullable(),
                TextInput::make('name')
                    ->label('Nome da Loja')
                    ->required(), // obrigatório
                TextInput::make('address')
                    ->label('Endereço')
                    ->required(), // obrigatório
                RichEditor::make('description')
                    ->columnSpan(2)
                    ->label('Descrição'),
                TextInput::make('phone')
                    ->label('Telefone')
                    ->required(), // obrigatório
                TextInput::make('email')
                    ->label('Email')->email()->required(), // obrigatório
                TextInput::make('city')
                    ->label('Cidade'),
                Select::make('state')
                    ->label('Estado')
                    ->options([
                        'sp' => 'SP',
                        'rj' => 'RJ',
                        'mg' => 'MG',
                    ])
                    ->native(false),
                TextInput::make('zip_code')
                    ->label('CEP'),
                TextInput::make('country')
                    ->label('País'),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StoreInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        //return StoresTable::configure($table);

        return $table
            ->columns([
                TextColumn::make('id')->label('#')->searchable()->sortable(),
                ImageColumn::make('logo')
                    ->label('Foto')
                    ->getStateUsing(function ($record) {
                        return $record->logo;
                    })
                    ->disk('public')
                    ->rounded()
                    ->size(50),
                TextColumn::make('name')->label('Nome da Loja')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable()->sortable(),
                TextColumn::make('phone')->label('Telefone')->searchable()->sortable(),
                TextColumn::make('city')->label('Cidade')->searchable()->sortable(),
                TextColumn::make('state')->label('Estado')->searchable()->sortable(),
                TextColumn::make('country')->label('País')->searchable()->sortable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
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
            'index' => ListStores::route('/'),
            'create' => CreateStore::route('/create'),
            'view' => ViewStore::route('/{record}'),
            'edit' => EditStore::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

}
