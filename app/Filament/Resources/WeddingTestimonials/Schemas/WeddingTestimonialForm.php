<?php

namespace App\Filament\Resources\WeddingTestimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class WeddingTestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('photo')
                    ->disk('public')
                    ->image()
                    ->required(),
                TextInput::make('occupation')
                    ->required()
                    ->maxLength(255),
                Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                Select::make('wedding_package_id')
                    ->relationship('weddingPackage', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
