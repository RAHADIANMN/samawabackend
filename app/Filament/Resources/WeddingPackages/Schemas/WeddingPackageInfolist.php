<?php

namespace App\Filament\Resources\WeddingPackages\Schemas;

use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Infolist;
use Filament\Schemas\Components\Fieldset as ComponentsFieldset;
use Filament\Schemas\Schema;

class WeddingPackageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            ComponentsFieldset::make('Details')
                ->schema([
                    TextEntry::make('name')
                        ->label('Nama Paket'),

                    // 🖼️ Thumbnail utama
                    ImageEntry::make('thumbnail')
                        ->label('Thumbnail')
                        ->disk('public')
                        ->visibility('public')
                        ->height(180)
                        ->square(),

                    // 🖼️ Galeri foto (relationship photos)
                    RepeatableEntry::make('photos')
                        ->label('Galeri Foto')
                        ->schema([
                            ImageEntry::make('photo')
                                ->disk('public')
                                ->visibility('public')
                                ->height(150)
                                ->square(),
                        ]),
                ]),

            ComponentsFieldset::make('Additional Info')
                ->schema([
                    TextEntry::make('about')
                        ->label('Deskripsi'),

                    TextEntry::make('price')
                        ->label('Harga')
                        ->money('IDR', true),

                    IconEntry::make('is_popular')
                        ->boolean()
                        ->label('Populer'),

                    TextEntry::make('city.name')
                        ->label('Kota'),

                    TextEntry::make('weddingOrganizer.name')
                        ->label('Wedding Organizer'),
                ]),
        ]);
    }
}
