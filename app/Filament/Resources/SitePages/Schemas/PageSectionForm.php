<?php

namespace App\Filament\Resources\SitePages\Schemas;

use App\Enums\IconOption;
use App\Enums\SectionType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

/**
 * Builds the section editor. Which fields are visible / required and how many
 * items may be added all come from App\Enums\SectionType, so changing the type
 * re-shapes the form instantly.
 */
class PageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Section')
                ->schema([
                    Select::make('type')
                        ->options(SectionType::class)
                        ->required()
                        ->native(false)
                        ->searchable()
                        ->live()
                        ->helperText(fn (Get $get) => self::type($get)?->getDescription() ?? 'Choose what kind of block this is.')
                        ->afterStateUpdated(function ($state, callable $set, Get $get) {
                            if (blank($get('key')) && ($type = SectionType::tryFrom((string) ($state?->value ?? $state)))) {
                                $set('key', $type->value);
                            }
                        }),
                    TextInput::make('key')
                        ->required()
                        ->maxLength(60)
                        ->alphaDash()
                        ->helperText('Unique per page. The frontend uses it as an anchor, e.g. #faq.')
                        ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, RelationManager $livewire) => $rule->where('page_id', $livewire->getOwnerRecord()->getKey())),
                    Toggle::make('status')->label('Visible on website')->default(true)->inline(false),
                ])
                ->columns(3),

            Section::make('Content')
                ->visible(fn (Get $get) => filled(self::type($get)?->fields()))
                ->schema([
                    TextInput::make('eyebrow')
                        ->label('Badge / Eyebrow')
                        ->maxLength(SectionType::maxLength('eyebrow'))
                        ->placeholder('e.g. Best Sellers')
                        ->visible(fn (Get $get) => self::uses($get, 'eyebrow')),
                    Select::make('icon')
                        ->options(IconOption::class)->native(false)->searchable()
                        ->visible(fn (Get $get) => self::uses($get, 'icon')),
                    TextInput::make('title')
                        ->label('Heading')
                        ->maxLength(SectionType::maxLength('title'))
                        ->required(fn (Get $get) => self::requires($get, 'title'))
                        ->visible(fn (Get $get) => self::uses($get, 'title'))
                        ->columnSpanFull(),
                    TextInput::make('highlight')
                        ->label('Highlighted words')
                        ->helperText('Shown on a new line in brand colour after the heading.')
                        ->maxLength(SectionType::maxLength('highlight'))
                        ->visible(fn (Get $get) => self::uses($get, 'highlight')),
                    Textarea::make('subtitle')
                        ->label('Sub heading')
                        ->rows(3)
                        ->maxLength(SectionType::maxLength('subtitle'))
                        ->visible(fn (Get $get) => self::uses($get, 'subtitle'))
                        ->columnSpanFull(),
                    Textarea::make('body')
                        ->label('Body text')
                        ->helperText('Leave a blank line between paragraphs.')
                        ->rows(8)
                        ->maxLength(SectionType::maxLength('body'))
                        ->required(fn (Get $get) => self::uses($get, 'body'))
                        ->visible(fn (Get $get) => self::uses($get, 'body'))
                        ->columnSpanFull(),
                    FileUpload::make('image')
                        ->image()->imageEditor()->disk('public')->directory('pages')->visibility('public')
                        ->maxSize(4096)
                        ->helperText('JPG / PNG / WebP, max 4 MB.')
                        ->visible(fn (Get $get) => self::uses($get, 'image'))
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Buttons')
                ->visible(fn (Get $get) => self::uses($get, 'cta') || self::uses($get, 'secondary_cta'))
                ->schema([
                    Grid::make(2)->visible(fn (Get $get) => self::uses($get, 'cta'))->schema([
                        TextInput::make('cta_label')->label('Primary button label')
                            ->maxLength(SectionType::maxLength('cta_label'))
                            ->required(fn (Get $get) => self::requires($get, 'cta')),
                        TextInput::make('cta_link')->label('Primary button link')
                            ->maxLength(SectionType::maxLength('cta_link'))
                            ->helperText('Use "whatsapp" to open a WhatsApp chat, or a path like /products.')
                            ->required(fn (Get $get) => filled($get('cta_label'))),
                    ]),
                    Grid::make(2)->visible(fn (Get $get) => self::uses($get, 'secondary_cta'))->schema([
                        TextInput::make('secondary_cta_label')->label('Secondary button label')->maxLength(SectionType::maxLength('cta_label')),
                        TextInput::make('secondary_cta_link')->label('Secondary button link')
                            ->maxLength(SectionType::maxLength('cta_link'))
                            ->required(fn (Get $get) => filled($get('secondary_cta_label'))),
                    ]),
                ]),

            Section::make('Items')
                ->description(fn (Get $get) => ($t = self::type($get))
                    ? "Add between {$t->minItems()} and {$t->maxItems()} items."
                    : null)
                ->visible(fn (Get $get) => self::type($get)?->hasItems() ?? false)
                ->schema([self::itemsRepeater()]),

            Section::make('Display options')
                ->visible(fn (Get $get) => ($t = self::type($get)) && ($t->recordLimit() || $t->supportsVariant() || $t->supportsImagePosition() || $t === SectionType::TESTIMONIALS))
                ->schema([
                    TextInput::make('settings.limit')
                        ->label('Number of records to show')
                        ->numeric()->integer()
                        ->minValue(fn (Get $get) => self::type($get)?->recordLimit()[0] ?? 1)
                        ->maxValue(fn (Get $get) => self::type($get)?->recordLimit()[1] ?? 50)
                        ->default(fn (Get $get) => self::type($get)?->recordLimit()[2])
                        ->helperText(fn (Get $get) => ($l = self::type($get)?->recordLimit()) ? "Between {$l[0]} and {$l[1]}." : null)
                        ->visible(fn (Get $get) => (bool) self::type($get)?->recordLimit()),
                    Select::make('settings.variant')
                        ->label('Colour style')
                        ->options(['default' => 'Light', 'primary' => 'Brand colour', 'dark' => 'Dark'])
                        ->default('default')->native(false)
                        ->visible(fn (Get $get) => (bool) self::type($get)?->supportsVariant()),
                    Select::make('settings.image_position')
                        ->label('Image position')
                        ->options(['left' => 'Left', 'right' => 'Right'])
                        ->default('left')->native(false)
                        ->visible(fn (Get $get) => (bool) self::type($get)?->supportsImagePosition()),
                    Toggle::make('settings.show_summary')
                        ->label('Show rating summary')
                        ->default(true)
                        ->visible(fn (Get $get) => self::type($get) === SectionType::TESTIMONIALS),
                ])
                ->columns(2),
        ]);
    }

    private static function itemsRepeater(): Repeater
    {
        $typeOf = fn (Get $get): ?SectionType => self::type($get, '../../type');
        $has = fn (string $field) => fn (Get $get) => array_key_exists($field, $typeOf($get)?->itemFields() ?? []);
        $label = fn (string $field, string $fallback) => fn (Get $get) => $typeOf($get)?->itemFields()[$field] ?? $fallback;
        $required = fn (string $field) => fn (Get $get) => in_array($field, $typeOf($get)?->requiredItemFields() ?? [], true);

        return Repeater::make('items')
            ->hiddenLabel()
            ->minItems(fn (Get $get) => self::type($get)?->minItems() ?? 0)
            ->maxItems(fn (Get $get) => self::type($get)?->maxItems() ?? 0)
            ->required(fn (Get $get) => (self::type($get)?->minItems() ?? 0) > 0)
            ->reorderableWithButtons()
            ->collapsible()
            ->cloneable()
            ->itemLabel(fn (array $state): ?string => $state['title'] ?? $state['value'] ?? null)
            ->addActionLabel('Add item')
            ->columns(2)
            ->schema([
                Select::make('icon')->label($label('icon', 'Icon'))->options(IconOption::class)->native(false)->searchable()
                    ->visible($has('icon'))->required($required('icon')),
                TextInput::make('value')->label($label('value', 'Value'))->maxLength(SectionType::maxLength('item_value'))
                    ->visible($has('value'))->required($required('value')),
                TextInput::make('title')->label($label('title', 'Title'))->maxLength(SectionType::maxLength('item_title'))
                    ->visible($has('title'))->required($required('title'))->columnSpanFull(),
                Textarea::make('description')->label($label('description', 'Description'))->rows(2)
                    ->maxLength(SectionType::maxLength('item_description'))
                    ->visible($has('description'))->required($required('description'))->columnSpanFull(),
                FileUpload::make('image')->label($label('image', 'Image'))
                    ->image()->imageEditor()->disk('public')->directory('pages')->visibility('public')->maxSize(4096)
                    ->visible($has('image'))->required($required('image'))->columnSpanFull(),
                TextInput::make('link')->label($label('link', 'Link'))->maxLength(SectionType::maxLength('item_link'))
                    ->visible($has('link'))->columnSpanFull(),
            ]);
    }

    public static function type(Get $get, string $path = 'type'): ?SectionType
    {
        $state = $get($path);

        return $state instanceof SectionType ? $state : SectionType::tryFrom((string) $state);
    }

    private static function uses(Get $get, string $field): bool
    {
        return in_array($field, self::type($get)?->fields() ?? [], true);
    }

    private static function requires(Get $get, string $field): bool
    {
        return self::uses($get, $field) && in_array($field, self::type($get)?->requiredFields() ?? [], true);
    }
}
