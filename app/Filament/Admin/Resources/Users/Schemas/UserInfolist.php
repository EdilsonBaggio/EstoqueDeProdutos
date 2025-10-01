<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('avatar')
                    ->label('Foto de Perfil')
                    ->disk('public')    
                    ->circular()        
                    ->height(100)       
                    ->width(100),

                TextEntry::make('name'),

                TextEntry::make('email')
                    ->label('Email address'),

                TextEntry::make('email_verified_at')
                    ->dateTime()
                    ->placeholder('-'),

                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),

                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
