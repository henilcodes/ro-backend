<?php

namespace App\Filament\Resources\Services;

use App\Enums\IconOption;
use App\Filament\Concerns\AdminOnlyMutations;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use UnitEnum;

class ServiceResource extends Resource
{
    use AdminOnlyMutations;

    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Group::make()->columnSpan(['default' => 3, 'lg' => 2])->schema([
                Section::make('Service')->columns(2)->schema([
                    TextInput::make('name')->required()->minLength(3)->maxLength(100)->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Set $set, ?Service $record) => $record ? null : $set('slug', hcGetSlug((string) $state))),
                    TextInput::make('slug')->required()->maxLength(120)->alphaDash()->unique(ignoreRecord: true),
                    TextInput::make('price_label')->label('Price')->maxLength(60)->placeholder('₹299 + parts'),
                    TextInput::make('duration')->maxLength(60)->placeholder('1-2 hours'),
                    Textarea::make('short_description')->label('Card description')->required()->minLength(10)->maxLength(255)->rows(2)->columnSpanFull(),
                    Textarea::make('description')->label('Full description')->maxLength(3000)->rows(4)->columnSpanFull(),
                    TagsInput::make('features')->placeholder('Add a feature and press Enter')->columnSpanFull()
                        ->rules(['array', 'min:1', 'max:8'])->nestedRecursiveRules(['string', 'max:80'])->required()
                        ->helperText('1–8 points. The card shows the first 3.'),
                ]),
            ]),
            Group::make()->columnSpan(['default' => 3, 'lg' => 1])->schema([
                Section::make('Display')->schema([
                    Toggle::make('status')->label('Active')->default(true),
                    Toggle::make('is_featured')->label('Show on home page')->default(true),
                    Toggle::make('is_bookable')->label('Bookable online')->default(true)
                        ->helperText('Appears in the booking form dropdown.'),
                    Select::make('icon')->options(IconOption::class)->native(false)->searchable()->required(),
                    FileUpload::make('image')->image()->imageEditor()->disk('public')->directory('services')->maxSize(4096)
                        ->helperText('Landscape 4:3 recommended.'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageSize(44)->square(),
                TextColumn::make('name')->searchable()->sortable()->weight('medium')->description(fn (Service $r) => $r->short_description)->wrap(),
                TextColumn::make('price_label')->label('Price'),
                TextColumn::make('duration'),
                TextColumn::make('enquiries_count')->counts('enquiries')->label('Bookings')->badge()->color('warning'),
                ToggleColumn::make('is_featured')->label('Home')->disabled(fn () => ! hcIsAdmin()),
                ToggleColumn::make('status')->label('Active')->disabled(fn () => ! hcIsAdmin()),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', hcIsAdmin())
            ->filters([TrashedFilter::make()])
            ->recordActions([EditAction::make()->iconButton(), DeleteAction::make()->iconButton(), RestoreAction::make()->iconButton()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}
