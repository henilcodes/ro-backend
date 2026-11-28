<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Details')->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('email')->label('Email address')->email()->required(),
                    Select::make('role')->label('Role')->options(hcGetLang('role'))->searchable()->preload()->required()->default('user')->disabled(fn($record): bool => $record !== null && $record->id === hcAuthUser()?->id)->native(false),
                    ToggleButtons::make('status')->label('Active')->boolean()->inline()->default(true)->disabled(fn($record): bool => $record !== null && $record->id === hcAuthUser()?->id),
                    TextInput::make('password')->password()->required(fn(string $operation) => $operation === 'create')->maxLength(255)->dehydrated(fn($state) => filled($state)),
                ])->columns(4)->columnSpanFull(),
            ]);
    }
}
