<?php

namespace App\Filament\Resources\BonusPackages\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BonusPackageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 TextEntry::make('name')
                    ->label('Bonus Name'),

                TextEntry::make('slug')
                    ->label('Slug'),

                ImageEntry::make('thumbnail')
                    ->label('Thumbnail')
                    ->disk('public') // ambil file dari storage/app/public
                    ->visibility('public')
                    ->height(150)
                    ->square(), // biar tampil proporsional

                TextEntry::make('price')
                    ->money()
                    ->label('Price'),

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
