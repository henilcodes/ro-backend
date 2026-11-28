<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Concerns\AdminOnlyMutations;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends Resource
{
    use AdminOnlyMutations;

    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components(ProductForm::categoryForm());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable()->weight('medium')->description(fn (Category $r) => $r->slug),
                TextColumn::make('products_count')->counts('products')->label('Products')->badge()->color('gray'),
                ToggleColumn::make('status')->label('Active')->disabled(fn () => ! hcIsAdmin()),
                TextColumn::make('updated_at')->since()->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', hcIsAdmin())
            ->filters([TrashedFilter::make()])
            ->recordActions([
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton()->disabled(fn (Category $r) => $r->products()->exists())
                    ->tooltip(fn (Category $r) => $r->products()->exists() ? 'Move its products first' : null),
                RestoreAction::make()->iconButton(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCategories::route('/')];
    }
}
