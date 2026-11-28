<?php

namespace App\Filament\Resources\World\States\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;

class StateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Basic Details')
                ->schema([
                    TextInput::make('name')
                        ->label('State Name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('iso2')
                        ->label('ISO Code')
                        ->maxLength(10),

                    TextInput::make('country_code')
                        ->label('Country Code')
                        ->maxLength(2)
                        ->required(),

                    TextInput::make('fips_code')
                        ->label('FIPS Code')
                        ->maxLength(50),
                    ToggleButtons::make('status')->label('Active')->default(true)->boolean()->inline(),

                ])
                ->columns(2),

            Section::make('Location')
                ->schema([
                    TextInput::make('latitude')
                        ->numeric(),

                    TextInput::make('longitude')
                        ->numeric(),
                ])
                ->columns(2),
        ]);
    }
}
