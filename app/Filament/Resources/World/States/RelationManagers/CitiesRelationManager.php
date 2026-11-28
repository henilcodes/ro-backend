<?php

namespace App\Filament\Resources\World\States\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class CitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'cities';

    public function form(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('City Details')
                ->schema([
                    TextInput::make('name')
                        ->label('City Name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('state_code')
                        ->label('State Code')
                        ->required()
                        ->maxLength(10),

                    TextInput::make('country_code')
                        ->label('Country Code')
                        ->required()
                        ->maxLength(2),
                    ToggleButtons::make('status')->label('Active')->default(true)->boolean()->inline(),
                ])
                ->columns(2),

            Section::make('Location')
                ->schema([
                    TextInput::make('latitude')
                        ->numeric()
                        ->required(),

                    TextInput::make('longitude')
                        ->numeric()
                        ->required(),
                ])->headerActions([
                    Action::make('openMap')
                        ->label('Open in Google Maps')
                        ->url(fn($record) => $record
                            ? 'https://www.google.com/maps/search/?api=1&query='
                            . $record->latitude
                            . ',' . $record->longitude
                            : '#')
                        ->openUrlInNewTab()->color('info')
                        ->icon('heroicon-o-map-pin'),

                ])
                ->columns(2),

        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->withoutGlobalScopes(['ActiveStatusScope']))
            ->columns([

                TextColumn::make('name')
                    ->label('City')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('state_code')
                    ->label('State Code')
                    ->toggleable(),

                TextColumn::make('country_code')
                    ->label('Country Code')
                    ->toggleable(),

                TextColumn::make('latitude')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('longitude')
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('status')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
