<?php

namespace App\Filament\Resources\SitePages\RelationManagers;

use App\Enums\SectionType;
use App\Filament\Resources\SitePages\Schemas\PageSectionForm;
use App\Models\PageSection;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    protected static ?string $title = 'Page Sections';

    public function isReadOnly(): bool
    {
        return ! hcIsAdmin();
    }

    public function form(Schema $schema): Schema
    {
        return PageSectionForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return $table
            ->description('Drag to reorder. Sections render top to bottom on the website.')
            ->recordTitleAttribute('title')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->paginated(false)
            ->columns([
                TextColumn::make('sort_order')->label('#')->width('3rem')->color('gray'),
                TextColumn::make('type')->badge()->color('primary'),
                TextColumn::make('title')->label('Heading')->placeholder('—')->limit(50)
                    ->description(fn (PageSection $record) => '#' . $record->key),
                TextColumn::make('items')->label('Items')
                    ->state(fn (PageSection $record) => $record->type->hasItems()
                        ? count($record->items ?? []) . ' / ' . $record->type->maxItems()
                        : ($record->type->isDynamic() ? 'auto' : '—'))
                    ->color(fn (PageSection $record) => $record->type->hasItems() && count($record->items ?? []) < $record->type->minItems() ? 'danger' : 'gray'),
                ToggleColumn::make('status')->label('Visible'),
            ])
            ->headerActions([
                CreateAction::make()->label('Add section')->icon('heroicon-m-plus')->modalWidth(Width::FourExtraLarge)
                    ->mutateDataUsing(fn (array $data) => self::normalise($data)),
            ])
            ->recordActions([
                EditAction::make()->iconButton()->modalWidth(Width::FourExtraLarge)
                    ->mutateDataUsing(fn (array $data) => self::normalise($data)),
                ReplicateAction::make()->iconButton()
                    ->mutateRecordDataUsing(fn (array $data) => [...$data, 'key' => $data['key'] . '-' . Str::lower(Str::random(4))]),
                DeleteAction::make()->iconButton(),
            ]);
    }

    /** Drop empty item rows and settings keys that do not apply to the type. */
    private static function normalise(array $data): array
    {
        $type = $data['type'] instanceof SectionType ? $data['type'] : SectionType::tryFrom((string) $data['type']);

        if (isset($data['items']) && is_array($data['items'])) {
            $data['items'] = array_values(array_map(
                fn ($item) => array_filter($item, fn ($v) => filled($v)),
                array_filter($data['items'], fn ($item) => filled(array_filter((array) $item)))
            ));
        }

        $data['settings'] = array_filter($data['settings'] ?? [], fn ($v) => $v !== null && $v !== '');
        if ($type && ! $type->recordLimit()) {
            unset($data['settings']['limit']);
        }

        return $data;
    }
}
