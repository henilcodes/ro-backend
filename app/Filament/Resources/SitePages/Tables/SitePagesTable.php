<?php

namespace App\Filament\Resources\SitePages\Tables;

use App\Enums\PageTemplate;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SitePagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable()->weight('medium')
                    ->description(fn (Page $record) => $record->path()),
                TextColumn::make('template')->badge()->sortable(),
                TextColumn::make('sections_count')->counts('sections')->label('Sections')->badge()->color('gray'),
                ToggleColumn::make('status')->label('Published')->disabled(fn () => ! hcIsAdmin()),
                ToggleColumn::make('show_in_footer')->label('Footer')->disabled(fn () => ! hcIsAdmin())->toggleable(),
                TextColumn::make('updated_at')->since()->sortable()->label('Updated'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                SelectFilter::make('template')->options(PageTemplate::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('preview')->icon('heroicon-m-arrow-top-right-on-square')->iconButton()
                    ->url(fn (Page $record) => rtrim((string) config('app.frontend_url'), '/') . $record->path(), shouldOpenInNewTab: true),
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
                RestoreAction::make()->iconButton(),
            ]);
    }
}
