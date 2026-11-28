<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReminderLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'reminderLogs';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('channels')
                    ->label('Channels')
                    ->formatStateUsing(function ($state): string {
                        return (string) hcGetLang('reminder_chanel.' . $state);
                    }),
                TextColumn::make('sent_at')
                    ->label('Sent At')
                    ->dateTime(hcGlobalDateTimeFormat())
                    ->sortable(),
                IconColumn::make('status')->label('Status')->boolean()->sortable(),
                TextColumn::make('created_at')
                    ->label('Logged At')
                    ->dateTime(hcGlobalDateTimeFormat())
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()->icon('heroicon-m-plus-circle'),
            ]);
    }
}
