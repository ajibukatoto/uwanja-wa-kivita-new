<?php

namespace App\Filament\Resources\Fighters\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FighterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('nickname')
                    ->default(null),
                FileUpload::make('profile_image')
                    ->image(),
                TextInput::make('nationality')
                    ->default(null),
                DatePicker::make('date_of_birth'),
                TextInput::make('height_cm')
                    ->numeric()
                    ->default(null),
                TextInput::make('weight_kg')
                    ->numeric()
                    ->default(null),
                TextInput::make('boxing_category')
                    ->default(null),
                TextInput::make('stance')
                    ->default(null),
                TextInput::make('wins')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('losses')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('draws')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('biography')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('draft'),
                TextInput::make('seo_title')
                    ->default(null),
                Textarea::make('meta_description')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
