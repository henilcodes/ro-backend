<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Summarizers\Count;
use Filament\Tables\Columns\Summarizers\Range;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Order')->searchable()->sortable(),
                TextColumn::make('customer.name')->label('Customer')->searchable()->sortable()->wrap(),
                TextColumn::make('status')->badge()->color(fn(string $state): string => match ($state) {
                    'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'warning',
                })->sortable()->formatStateUsing(fn($state) => hcGetLang('order_status.' . $state)),
                TextColumn::make('payment_status')->label('Payment')->badge()->formatStateUsing(fn($state) => hcGetLang('payment_status.' . $state))
                    ->color(fn(string $state): string => $state === 'paid' ? 'success' : 'warning')->sortable(),

                TextColumn::make('grand_total')->label('Grand')->money('INR')->sortable(),
                TextColumn::make('paid_total')->label('Paid')->money('INR')->sortable()->summarize([
                    Sum::make()->prefix('₹ ')->label('Total Paid'),
                ]),
                TextColumn::make('due_total')->label('Due')->money('INR')->sortable()->summarize([
                    Sum::make()->prefix('₹ ')->label('Total Due'),
                ]),
                TextColumn::make('ordered_at')->label('Ordered')->dateTime(hcGlobalDateTimeFormat())->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime(hcGlobalDateTimeFormat())->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime(hcGlobalDateTimeFormat())->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(hcGetLang('order_status')),
                SelectFilter::make('payment_status')->label('Payment Status')->options(hcGetLang('payment_status')),
            ])
            ->defaultSort('ordered_at', 'desc')
            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton()->visible(fn($record) => $record->status !== 'completed'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
