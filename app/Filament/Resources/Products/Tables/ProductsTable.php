<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enums\PurificationTechnology;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('images')->label('')->disk('public')->limit(1)->square()->imageSize(44),
                TextColumn::make('name')->label('Product')->searchable(['name', 'sku'])->sortable()->limit(45)->weight('medium')
                    ->description(fn (Product $record) => collect([$record->capacity, implode('+', $record->technologies ?? [])])->filter()->join(' • ')),
                TextColumn::make('categories.name')->label('Category')->badge()->color('gray')->limitList(1)->toggleable(),
                TextColumn::make('selling_price')->label('Price')->sortable()->formatStateUsing(fn ($state) => '₹' . number_format((float) $state)),
                TextColumn::make('rating')->sortable()->formatStateUsing(fn ($state, Product $record) => "★ {$state} ({$record->review_count})")->toggleable(),
                ToggleColumn::make('is_featured')->label('Featured')->disabled(fn () => ! hcIsAdmin()),
                ToggleColumn::make('in_stock')->label('In stock')->disabled(fn () => ! hcIsAdmin()),
                ToggleColumn::make('status')->label('Published')->disabled(fn () => ! hcIsAdmin()),
                TextColumn::make('items_count')->label('Orders')->counts('items')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime(hcGlobalDateTimeFormat())->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('status')->label('Published'),
                TernaryFilter::make('is_featured')->label('Featured'),
                TernaryFilter::make('in_stock')->label('In stock'),
                SelectFilter::make('categories')->relationship('categories', 'name')->multiple()->preload(),
                SelectFilter::make('technology')->options(PurificationTechnology::class)
                    ->query(fn (Builder $query, array $data) => $query->when($data['value'] ?? null, fn ($q, $v) => $q->where('technologies', 'like', '%"' . $v . '"%'))),
                TrashedFilter::make(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', hcIsAdmin())
            ->recordActions([
                Action::make('preview')->icon('heroicon-m-arrow-top-right-on-square')->iconButton()->color('gray')
                    ->url(fn (Product $record) => rtrim((string) config('app.frontend_url'), '/') . '/products/' . $record->slug, shouldOpenInNewTab: true),
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('feature')->label('Mark featured')->icon('heroicon-m-star')
                        ->action(fn (Collection $records) => $records->each->update(['is_featured' => true]))->deselectRecordsAfterCompletion(),
                    BulkAction::make('unpublish')->label('Unpublish')->icon('heroicon-m-eye-slash')->color('warning')
                        ->action(fn (Collection $records) => $records->each->update(['status' => false]))->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ])->visible(fn () => hcIsAdmin()),
            ]);
    }
}
