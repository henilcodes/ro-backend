<?php

namespace App\Filament\Resources\World\Countries\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                
            Section::make('Basic Information')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(100),

                    TextInput::make('iso2')
                        ->label('ISO 2')
                        ->maxLength(2),

                    TextInput::make('iso3')
                        ->label('ISO 3')
                        ->maxLength(3),

                    TextInput::make('phonecode')
                        ->label('Phone Code'),

                    TextInput::make('capital'),
                    ToggleButtons::make('status')->label('Active')->default(true)->boolean()->inline(),
                ])
                ->columns(2),

            Section::make('Currency & Region')
                ->schema([
                    TextInput::make('currency'),
                    TextInput::make('currency_symbol'),

                    TextInput::make('region'),
                    TextInput::make('subregion'),

                    TextInput::make('tld')
                        ->label('Top Level Domain'),

                    TextInput::make('native')
                        ->label('Native Name'),
                ])
                ->columns(2),

            Section::make('Location')
                ->schema([
                    TextInput::make('latitude')
                        ->numeric(),

                    TextInput::make('longitude')
                        ->numeric(),

                    TextInput::make('emoji'),
                    TextInput::make('emojiU'),
                ])
                ->columns(2)->collapsible()->collapsed(),

            Section::make('Extra Data')
                ->schema([
                    Textarea::make('timezones')
                        ->rows(3),

                    Textarea::make('translations')
                        ->rows(3),

                    TextInput::make('wikiDataId')
                        ->label('Wiki Data ID'),
                ])
                ->columns(1)->collapsible()->collapsed(),
            ]);
    }
}
