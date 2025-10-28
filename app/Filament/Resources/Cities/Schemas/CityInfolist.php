<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               TextEntry::make('name')
                    ->label('City Name'),

                TextEntry::make('slug')
                    ->label('Slug'),

                ImageEntry::make('icon')
                    ->label('Icon')
                    ->disk('public') // ambil dari storage/app/public
                    ->visibility('public')
                    ->square(), // biar proporsional

                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->label('Deleted At'),

                TextEntry::make('created_at')
                    ->dateTime()
                    ->label('Created At'),

                TextEntry::make('updated_at')
                    ->dateTime()
                    ->label('Updated At'),
            ]);
    }
}
