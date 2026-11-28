<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\IconOption;
use App\Enums\PurificationTechnology;
use App\Models\Product;
use Closure;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make('Product')->persistTabInQueryString()->columnSpanFull()->tabs([
                Tab::make('Basics')->icon('heroicon-o-information-circle')->schema([
                    Section::make('Product Details')->schema([
                        TextInput::make('name')->required()->minLength(3)->maxLength(100)->rules([
                            fn (?Product $record): Closure => function (string $attribute, $value, Closure $fail) use ($record) {
                                $query = Product::query()->where('slug', hcGetSlug($value));
                                if ($record) {
                                    $query->whereKeyNot($record->getKey());
                                }
                                if ($query->exists()) {
                                    $fail('The name has already been taken.');
                                }
                            },
                        ])->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?Product $record) => $record ? null : $set('slug', hcGetSlug((string) $state))),
                        TextInput::make('slug')->required()->maxLength(120)->alphaDash()->unique(ignoreRecord: true)
                            ->helperText('Website URL: /products/{slug}. Changing it breaks old links.'),
                        TextInput::make('sku')->label('SKU')->maxLength(64)->unique(ignoreRecord: true)->default(fn () => hcDateFormate(null, 'YmdHis')),
                        Select::make('categories')->relationship('categories', 'name')->label('Category')->multiple()->required()->preload()->searchable()
                            ->createOptionForm(self::categoryForm())->native(false)
                            ->helperText('The first category is shown on the product card.'),
                        TextInput::make('short_description')->required()->minLength(10)->maxLength(160)->columnSpanFull()
                            ->helperText('One line shown on product cards (max 160 characters).'),
                        Textarea::make('description')->label('Overview')->required()->minLength(30)->maxLength(5000)->rows(6)->columnSpanFull()
                            ->helperText('Shown in the “Product Overview” section of the detail page.'),
                    ])->columns(['default' => 1, 'md' => 2]),

                    Section::make('Pricing & Inventory')->schema([
                        TextInput::make('selling_price')->label('Selling price')->required()->prefix('₹')->numeric()->minValue(0)->maxValue(9999999),
                        TextInput::make('mrp')->label('MRP')->prefix('₹')->numeric()->minValue(0)->maxValue(9999999)
                            ->gte('selling_price')
                            ->helperText('Optional. Used to show the discount when prices are visible.'),
                        TextInput::make('cost_price')->label('Cost')->numeric()->prefix('₹')->minValue(0)->helperText('Internal only.'),
                        Select::make('unit')->label('Unit')->options(hcGetLang('product_unit'))->native(false)->default('pcs')->required(),
                        TextInput::make('unit_value')->required()->label('Unit value')->numeric()->minValue(0)->default(1),
                        ToggleButtons::make('status')->label('Published')->boolean()->inline()->default(true)
                            ->helperText('Unpublished products are hidden from the website.'),
                    ])->columns(['default' => 2, 'md' => 3]),
                ]),

                Tab::make('Website')->icon('heroicon-o-globe-alt')->schema([
                    Section::make('Purifier Details')->schema([
                        CheckboxList::make('technologies')->label('Purification technology')
                            ->options(PurificationTechnology::class)->columns(['default' => 2, 'md' => 4])->columnSpanFull()
                            ->maxItems(5)->helperText('Shown as “RO+UV+UF”. Leave empty for spare parts.'),
                        TextInput::make('capacity')->maxLength(30)->placeholder('8L')
                            ->datalist(['5L', '6L', '7L', '8L', '10L', '12L', '15L', '20L', 'N/A'])
                            ->helperText('Storage capacity, used for the Capacity filter.'),
                        TextInput::make('warranty')->maxLength(50)->placeholder('2 Years')
                            ->datalist(['6 Months', '1 Year', '2 Years', '3 Years', '5 Years']),
                    ])->columns(2),
                    Section::make('Badges & Ranking')->schema([
                        Toggle::make('in_stock')->label('In stock')->default(true)->helperText('Off shows “Made to Order”.'),
                        Toggle::make('installation_included')->label('Free installation')->default(true),
                        Toggle::make('is_featured')->label('Featured on home page')->default(false),
                        TextInput::make('rating')->numeric()->minValue(0)->maxValue(5)->step(0.1)->default(4.5)->suffix('/ 5'),
                        TextInput::make('review_count')->label('Review count')->numeric()->integer()->minValue(0)->maxValue(10000000)->default(0),
                        TextInput::make('sort_order')->numeric()->integer()->minValue(0)->default(0)->helperText('Lower shows first.'),
                    ])->columns(['default' => 2, 'md' => 3]),
                ]),

                Tab::make('Features & Specs')->icon('heroicon-o-list-bullet')->schema([
                    Section::make('Key Features')->schema([
                        TagsInput::make('features')->hiddenLabel()->placeholder('Type a feature and press Enter')
                            ->nestedRecursiveRules(['string', 'min:2', 'max:80'])
                            ->rules(['array', 'max:12'])
                            ->helperText('Up to 12 features, 80 characters each.'),
                    ]),
                    Section::make('Technical Specifications')->schema([
                        KeyValue::make('specifications')->hiddenLabel()->keyLabel('Specification')->valueLabel('Value')
                            ->keyPlaceholder('Storage Capacity')->valuePlaceholder('8 Liters')
                            ->reorderable()
                            ->rules(['array', 'max:20'])
                            ->helperText('Up to 20 rows.'),
                    ]),
                ]),

                Tab::make('Media')->icon('heroicon-o-photo')->schema([
                    FileUpload::make('images')->image()->multiple()->reorderable()->appendFiles()->minFiles(1)->maxFiles(6)->maxSize(4096)
                        ->disk('public')->directory('products')->visibility('public')->imageEditor()->panelLayout('grid')
                        ->required()
                        ->helperText('1–6 images (JPG/PNG/WebP, max 4 MB each). The first image is the cover. Square images look best.'),
                ]),

                Tab::make('SEO')->icon('heroicon-o-magnifying-glass')->schema([
                    TextInput::make('meta_title')->maxLength(70)->helperText('Defaults to “{name} | PureTech Water Purifier”.'),
                    Textarea::make('meta_description')->rows(3)->maxLength(170)->helperText('Defaults to the short description.'),
                ]),
            ]),
        ]);
    }

    public static function categoryForm(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')->required()->maxLength(100)->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Set $set) => $set('slug', hcGetSlug((string) $state))),
                TextInput::make('slug')->required()->maxLength(100)->alphaDash()->unique('categories', 'slug', ignoreRecord: true),
                Select::make('icon')->options(IconOption::class)->native(false)->searchable(),
                Toggle::make('status')->label('Active')->default(true)->inline(false),
                Textarea::make('description')->maxLength(255)->columnSpanFull()->autosize(),
            ]),
        ];
    }
}
