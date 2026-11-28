<?php

namespace App\Filament\Resources\SitePages\Schemas;

use App\Enums\PageTemplate;
use App\Models\Page;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SitePageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Group::make()->columnSpan(['default' => 3, 'lg' => 2])->schema([
                Section::make('Page')->columns(2)->schema([
                    TextInput::make('title')->required()->maxLength(120)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (?string $state, Set $set, ?Page $record) {
                            if (! $record) {
                                $set('slug', hcGetSlug((string) $state));
                            }
                        }),
                    TextInput::make('slug')->required()->maxLength(120)->alphaDash()->unique(ignoreRecord: true)
                        ->disabled(fn (?Page $record) => (bool) $record?->template?->isSystem())
                        ->dehydrated()
                        ->helperText(fn (Get $get) => 'URL: ' . self::template($get)->path((string) $get('slug'))),
                    Select::make('template')->options(PageTemplate::class)->required()->native(false)->live()
                        ->default(PageTemplate::CONTENT)
                        ->disabled(fn (?Page $record) => (bool) $record?->template?->isSystem())
                        ->dehydrated()
                        ->helperText('Built-in templates render their own layout; build them from sections below.'),
                ]),
                Section::make('Body')
                    ->description('Rich text shown on content pages such as Privacy Policy.')
                    ->visible(fn (Get $get) => self::template($get) === PageTemplate::CONTENT)
                    ->schema([
                        RichEditor::make('body')->hiddenLabel()->required()->maxLength(60000)
                            ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('pages/attachments'),
                    ]),
            ]),
            Group::make()->columnSpan(['default' => 3, 'lg' => 1])->schema([
                Section::make('Visibility')->schema([
                    Toggle::make('status')->label('Published')->default(true),
                    Toggle::make('show_in_header')->label('Show in header menu'),
                    Toggle::make('show_in_footer')->label('Show in footer links'),
                    TextInput::make('sort_order')->numeric()->integer()->minValue(0)->default(0),
                ]),
                Section::make('SEO')->collapsible()->schema([
                    TextInput::make('meta_title')->maxLength(70)->helperText('Recommended 50–60 characters.'),
                    Textarea::make('meta_description')->rows(3)->maxLength(170)->helperText('Recommended 120–160 characters.'),
                    FileUpload::make('og_image')->label('Share image')->image()->disk('public')->directory('pages/og')->maxSize(2048),
                ]),
            ]),
        ]);
    }

    private static function template(Get $get): PageTemplate
    {
        $state = $get('template');

        return $state instanceof PageTemplate ? $state : (PageTemplate::tryFrom((string) $state) ?? PageTemplate::CONTENT);
    }
}
