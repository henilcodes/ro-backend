<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->label('Email address')->searchable(),
                TextColumn::make('role')->label('Role')->searchable()->badge()->formatStateUsing(fn($state)=>hcGetLang('role.'.$state)),
                IconColumn::make('status')->boolean()->label('Active'),
                TextColumn::make('updated_at')->dateTime(hcGlobalDateTimeFormat())->sortable(),
                TextColumn::make('created_at')->dateTime(hcGlobalDateTimeFormat())->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('status')->label('Status')->trueLabel('Active')->falseLabel('Inactive'),
            ])->defaultSort('updated_at', 'desc')
            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
            ]);
    }
}
