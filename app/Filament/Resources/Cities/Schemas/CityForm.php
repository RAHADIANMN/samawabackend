<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Nama Kota')
                ->required()
                ->maxLength(255),

            FileUpload::make('icon')
                ->label('Icon Kota')
                ->image()
                ->directory('city-icons')
                ->disk('public')
                ->required(),
            ]);
    }
}
