<?php

namespace App\Filament\Resources\World\Countries\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CountryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                    Section::make('Basic Information')
                ->schema([
                    TextEntry::make('name')
                        ->label('Country Name'),

                    TextEntry::make('iso2')
                        ->label('ISO 2'),

                    TextEntry::make('iso3')
                        ->label('ISO 3'),

                    TextEntry::make('phonecode')
                        ->label('Phone Code'),

                    TextEntry::make('capital')
                        ->label('Capital'),

                    IconEntry::make('status')
                        ->boolean()
                        ->label('Active'),
                ])
                ->columns(2),

            Section::make('Currency & Region')
                ->schema([
                    TextEntry::make('currency'),
                    TextEntry::make('currency_symbol'),

                    TextEntry::make('region'),
                    TextEntry::make('subregion'),

                    TextEntry::make('tld')
                        ->label('Top Level Domain'),

                    TextEntry::make('native')
                        ->label('Native Name'),
                ])
                ->columns(2),

            Section::make('Location')
                ->schema([
                    TextEntry::make('latitude'),
                    TextEntry::make('longitude'),

                    TextEntry::make('emoji'),
                    TextEntry::make('emojiU'),

                ])->collapsible()->collapsed()->columns(2),

            Section::make('Extra Data')
                ->schema([
                    TextEntry::make('timezones')
                        ->columnSpanFull(),

                    TextEntry::make('translations')
                        ->columnSpanFull(),

                    TextEntry::make('wikiDataId')
                        ->label('Wiki Data ID'),
                ])->collapsible()->collapsed(),
            ]);
    }
}
