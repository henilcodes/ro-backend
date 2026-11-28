<?php

namespace App\Filament\Resources\World\States\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Section;

class StateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Basic Details')
                ->schema([
                    TextEntry::make('name')
                        ->label('State Name'),

                    TextEntry::make('iso2')
                        ->label('ISO Code'),

                    TextEntry::make('country_code')
                        ->label('Country Code'),

                    TextEntry::make('fips_code')
                        ->label('FIPS Code'),
                    IconEntry::make('status')->label('Active')->boolean(),
                ])
                ->columns(2),

            Section::make('Location')->schema([
                TextEntry::make('latitude'),
                TextEntry::make('longitude'),
            ])->columns(2),
        ]);
    }
}
