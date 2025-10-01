<?php

namespace App\Filament\Admin\Resources\Products;

use App\Filament\Admin\Resources\Products\Pages\CreateProduct;
use App\Filament\Admin\Resources\Products\Pages\EditProduct;
use App\Filament\Admin\Resources\Products\Pages\ListProducts;
use App\Filament\Admin\Resources\Products\Pages\ViewProduct;
use App\Filament\Admin\Resources\Products\Schemas\ProductForm;
use App\Filament\Admin\Resources\Products\Schemas\ProductInfolist;
use App\Filament\Admin\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\RichEditor;



class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocument;

    public static function form(Schema $schema): Schema
    {
        //return ProductForm::configure($schema);

        return $schema
            ->columns(2)
            ->schema([
                TextInput::make('name')
                    ->label('Nome do Produto')
                    ->required(), 
                Textarea::make('description')
                    ->label('Descrição do Produto')
                    ->rows(3)
                    ->columnSpan(2)
                    ->nullable(),
                TextInput::make('price')
                    ->label('Preço do Produto')
                    ->numeric()
                    ->required(),
                TextInput::make('quantity') // Adiciona o campo quantidade
                    ->label('Quantidade')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                Select::make('store_id')
                    ->label('Loja')
                    ->relationship('store', 'name')
                    ->required(),
                FileUpload::make('image')
                    ->label('Imagem do Produto')
                    ->image()
                    ->directory('products')
                    ->disk('public')
                    ->columnSpan(2)
                    ->maxSize(1024) // 1MB
                    ->nullable(),
                RichEditor::make('detailed_description')
                    ->label('Descrição Detalhada do Produto')
                    ->columnSpan(2)
                    ->nullable(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProductInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'view' => ViewProduct::route('/{record}'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }


    public static function getNavigationSort(): ?int
    {
        return 2;
    }

}
