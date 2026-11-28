<?php

namespace App\Filament\Resources\World\Countries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CountriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('name')
                    ->label('Country')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('iso2')
                    ->label('ISO2')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('iso3')
                    ->label('ISO3')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('capital')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('currency')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('phonecode')
                    ->label('Phone')
                    ->toggleable(),

                TextColumn::make('region')
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('status')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('status')->label('Active Status')->boolean()->default(true),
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
