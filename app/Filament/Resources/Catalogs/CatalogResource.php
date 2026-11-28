<?php

namespace App\Filament\Resources\Catalogs;

use App\Enums\CatalogType;
use App\Filament\Concerns\AdminOnlyMutations;
use App\Filament\Resources\Catalogs\Pages\ManageCatalogs;
use App\Models\Catalog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

class CatalogResource extends Resource
{
    use AdminOnlyMutations;

    /** Allowed upload types for downloads. */
    public const ACCEPTED_TYPES = [
        'application/pdf',
        'image/jpeg', 'image/png', 'image/webp',
        'application/zip', 'application/x-zip-compressed',
        'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ];

    protected static ?string $model = Catalog::class;

    protected static ?string $navigationLabel = 'Catalogs & Downloads';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->required()->minLength(3)->maxLength(120)->live(onBlur: true)
                ->afterStateUpdated(fn ($state, Set $set, ?Catalog $record) => $record ? null : $set('slug', hcGetSlug((string) $state))),
            TextInput::make('slug')->required()->maxLength(140)->alphaDash()->unique(ignoreRecord: true),
            Select::make('type')->options(CatalogType::class)->required()->native(false)->default(CatalogType::CATALOG),
            Select::make('product_id')->label('Attach to product')->relationship('product', 'name')->searchable()->preload()->native(false)
                ->helperText('Brochures attached to a product power its “Download Brochure” button.'),
            Textarea::make('description')->maxLength(500)->rows(2)->columnSpanFull(),
            FileUpload::make('file')->label('File')->required()
                ->disk(Catalog::DISK)->directory('catalogs')->visibility('public')
                ->acceptedFileTypes(self::ACCEPTED_TYPES)
                ->maxSize(20480)
                ->storeFileNamesIn('file_name')
                ->downloadable()->openable()
                ->helperText('PDF, image, Word, Excel or ZIP — max 20 MB.')
                ->columnSpanFull(),
            FileUpload::make('cover_image')->image()->imageEditor()->disk('public')->directory('catalogs/covers')->maxSize(2048)
                ->helperText('Optional thumbnail (A4 portrait works best).'),
            Toggle::make('status')->label('Published')->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable()->weight('medium')
                    ->description(fn (Catalog $r) => collect([$r->extension(), $r->humanSize()])->filter()->join(' · ')),
                TextColumn::make('type')->badge(),
                TextColumn::make('product.name')->label('Product')->placeholder('—')->limit(30),
                TextColumn::make('download_count')->label('Downloads')->sortable()->badge()->color('success'),
                ToggleColumn::make('status')->label('Published')->disabled(fn () => ! hcIsAdmin()),
                TextColumn::make('updated_at')->since()->sortable()->toggleable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', hcIsAdmin())
            ->filters([SelectFilter::make('type')->options(CatalogType::class), TrashedFilter::make()])
            ->recordActions([
                Action::make('download')->icon('heroicon-m-arrow-down-tray')->iconButton()->color('gray')
                    ->url(fn (Catalog $r) => Storage::disk(Catalog::DISK)->url($r->file), shouldOpenInNewTab: true),
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
                RestoreAction::make()->iconButton(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCatalogs::route('/')];
    }
}
