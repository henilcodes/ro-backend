<?php

namespace App\Filament\Pages;

use App\Enums\SocialPlatform;
use App\Support\SiteSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Contact details, WhatsApp, social links, booking options and SEO defaults
 * used across the whole website.
 */
class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $title = 'Site Settings';

    protected static ?string $slug = 'settings/site';

    protected static ?int $navigationSort = 1;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return hcIsAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(SiteSettings::all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make('Settings')->persistTabInQueryString()->tabs([
                Tab::make('General')->icon('heroicon-o-building-storefront')->schema([
                    Section::make('Brand')->columns(2)->schema([
                        TextInput::make('site_name')->required()->maxLength(40),
                        TextInput::make('site_tagline')->maxLength(60),
                        TextInput::make('company_name')->label('Legal company name')->required()->maxLength(100),
                        FileUpload::make('logo')->image()->disk('public')->directory('settings')->maxSize(1024)
                            ->helperText('Optional. Square PNG/SVG, shown in the header and footer.'),
                        Textarea::make('footer_about')->label('Footer description')->maxLength(300)->rows(3)->columnSpanFull(),
                        TextInput::make('copyright_text')->maxLength(150)->helperText('Use {year} for the current year.')->columnSpanFull(),
                    ]),
                    Section::make('Pricing display')->columns(2)->schema([
                        TextInput::make('starting_price')->label('“Starting from” price')->numeric()->integer()->prefix('₹')
                            ->required()->minValue(0)->maxValue(10000000),
                        Toggle::make('show_prices')->label('Show product prices on the website')->inline(false)
                            ->helperText('Off = showcase mode with “Book on WhatsApp” only.'),
                    ]),
                    Section::make('Announcement bar')->columns(2)->schema([
                        Toggle::make('announcement_enabled')->label('Show announcement bar')->live()->columnSpanFull(),
                        TextInput::make('announcement_text')->maxLength(120)
                            ->required(fn (Get $get) => (bool) $get('announcement_enabled')),
                        TextInput::make('announcement_link')->maxLength(255)->placeholder('/products'),
                    ]),
                ]),

                Tab::make('Contact')->icon('heroicon-o-phone')->schema([
                    Section::make('WhatsApp & phone')->columns(3)->schema([
                        TextInput::make('whatsapp_number')->required()
                            ->regex('/^[1-9]\d{9,14}$/')
                            ->validationMessages(['regex' => 'Digits only, with country code and no +, e.g. 919724999528.'])
                            ->helperText('Digits with country code, e.g. 919724999528.'),
                        TextInput::make('whatsapp_display')->label('Displayed as')->required()->maxLength(25),
                        TextInput::make('primary_phone')->label('Click-to-call number')->tel()->required()->maxLength(20),
                        TextInput::make('support_label')->maxLength(60)->columnSpanFull(),
                    ]),
                    Section::make('Phone numbers & emails')->columns(2)->schema([
                        Repeater::make('phones')->schema([
                            TextInput::make('label')->required()->maxLength(30),
                            TextInput::make('number')->required()->tel()->maxLength(20),
                        ])->columns(2)->minItems(1)->maxItems(4)->defaultItems(1)->addActionLabel('Add phone'),
                        Repeater::make('emails')->schema([
                            TextInput::make('label')->required()->maxLength(30),
                            TextInput::make('email')->required()->email()->maxLength(120),
                        ])->columns(2)->minItems(1)->maxItems(4)->defaultItems(1)->addActionLabel('Add email'),
                    ]),
                    Section::make('Address & hours')->columns(2)->schema([
                        Textarea::make('address')->required()->maxLength(300)->rows(4)->helperText('One line per row.'),
                        Repeater::make('business_hours')->schema([
                            TextInput::make('label')->required()->maxLength(30)->placeholder('Mon - Sat'),
                            TextInput::make('value')->required()->maxLength(40)->placeholder('9:00 AM - 8:00 PM'),
                        ])->columns(2)->minItems(1)->maxItems(7)->addActionLabel('Add row'),
                        TextInput::make('map_embed_url')->label('Google Maps embed URL')->url()->maxLength(1000)->columnSpanFull()
                            ->rule('starts_with:https://www.google.com/maps')
                            ->helperText('Google Maps → Share → Embed a map → copy the src="…" URL.'),
                        TextInput::make('map_link')->label('“Get directions” link')->url()->maxLength(500)->columnSpanFull(),
                    ]),
                ]),

                Tab::make('Social')->icon('heroicon-o-share')->schema([
                    Repeater::make('social_links')->hiddenLabel()->schema([
                        Select::make('platform')->options(SocialPlatform::class)->required()->native(false)->distinct()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                        TextInput::make('url')->required()->url()->maxLength(255),
                    ])->columns(2)->maxItems(count(SocialPlatform::cases()))->reorderableWithButtons()->addActionLabel('Add social link'),
                ]),

                Tab::make('WhatsApp messages')->icon('heroicon-o-chat-bubble-left-right')->schema([
                    Section::make()->description('Pre-filled text when a visitor taps “Book on WhatsApp”. Placeholders: {site}, {context}, {product}, {service}, {link} (page URL).')->schema([
                        Textarea::make('whatsapp_general_message')->label('General enquiry')->required()->maxLength(500)->rows(3),
                        Textarea::make('whatsapp_product_message')->label('Product booking')->required()->maxLength(500)->rows(4)
                            ->rule('regex:/\{product\}/')->validationMessages(['regex' => 'Must contain {product}.']),
                        Textarea::make('whatsapp_service_message')->label('Service booking')->required()->maxLength(500)->rows(4)
                            ->rule('regex:/\{service\}/')->validationMessages(['regex' => 'Must contain {service}.']),
                    ]),
                ]),

                Tab::make('Booking & forms')->icon('heroicon-o-calendar-days')->schema([
                    Section::make()->columns(2)->schema([
                        TagsInput::make('time_slots')->required()->placeholder('9:00 AM - 11:00 AM')
                            ->rules(['array', 'min:1', 'max:10'])->nestedRecursiveRules(['string', 'max:40'])
                            ->helperText('1–10 slots shown in the service booking form.')->columnSpanFull(),
                        TextInput::make('booking_max_days_ahead')->label('Allow booking up to (days ahead)')->numeric()->integer()
                            ->required()->minValue(1)->maxValue(365),
                        TextInput::make('notify_email')->label('Notification email (private)')->email()->maxLength(120)
                            ->helperText('Not shown on the website.'),
                        Textarea::make('booking_success_message')->required()->maxLength(255)->rows(2),
                        Textarea::make('contact_success_message')->required()->maxLength(255)->rows(2),
                    ]),
                ]),

                Tab::make('SEO & ratings')->icon('heroicon-o-magnifying-glass')->schema([
                    Section::make()->columns(2)->schema([
                        TextInput::make('meta_title')->label('Default meta title')->required()->maxLength(70),
                        FileUpload::make('og_image')->label('Default share image')->image()->disk('public')->directory('settings')->maxSize(2048)
                            ->helperText('1200×630 recommended.'),
                        Textarea::make('meta_description')->label('Default meta description')->required()->maxLength(170)->rows(3)->columnSpanFull(),
                        TextInput::make('rating_value')->label('Overall rating')->numeric()->minValue(0)->maxValue(5)->step(0.1)->required()->suffix('/ 5'),
                        TextInput::make('rating_count_label')->label('Rating sub-label')->maxLength(60)->placeholder('10,000+ verified reviews'),
                    ]),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save settings')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        SiteSettings::setMany($this->form->getState());

        Notification::make()->success()->title('Settings saved')->body('Changes are live on the website.')->send();
    }
}
