<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Concerns\AdminOnlyMutations;
use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    use AdminOnlyMutations;

    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->minLength(2)->maxLength(80),
            TextInput::make('location')->maxLength(80)->placeholder('Mumbai, Maharashtra'),
            ToggleButtons::make('rating')->options([1 => '1★', 2 => '2★', 3 => '3★', 4 => '4★', 5 => '5★'])->inline()->required()->default(5)
                ->rules(['integer', 'between:1,5']),
            DatePicker::make('reviewed_at')->label('Review date')->native(false)->maxDate(now())->default(now()),
            Textarea::make('review')->required()->minLength(20)->maxLength(600)->rows(4)->columnSpanFull()
                ->helperText('20–600 characters. Cards show about 4 lines.'),
            Select::make('product_id')->label('Linked product')->relationship('product', 'name')->searchable()->preload()->native(false)
                ->helperText('Optional — or type a label below.'),
            TextInput::make('product_label')->label('Product / service label')->maxLength(100)->placeholder('Annual Maintenance Plan'),
            FileUpload::make('avatar')->image()->avatar()->imageEditor()->disk('public')->directory('testimonials')->maxSize(1024),
            Toggle::make('status')->label('Show on website')->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')->label('')->disk('public')->circular()->imageSize(36)
                    ->defaultImageUrl(fn (Testimonial $r) => 'https://ui-avatars.com/api/?background=0891b2&color=fff&name=' . urlencode($r->name)),
                TextColumn::make('name')->searchable()->weight('medium')->description(fn (Testimonial $r) => $r->location),
                TextColumn::make('rating')->formatStateUsing(fn (int $state) => str_repeat('★', $state) . str_repeat('☆', 5 - $state))->color('warning')->sortable(),
                TextColumn::make('review')->limit(70)->wrap()->toggleable(),
                TextColumn::make('product_label')->label('Product')->placeholder('—')->toggleable(),
                ToggleColumn::make('status')->label('Visible')->disabled(fn () => ! hcIsAdmin()),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', hcIsAdmin())
            ->filters([SelectFilter::make('rating')->options([5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star'])])
            ->recordActions([EditAction::make()->iconButton(), DeleteAction::make()->iconButton()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTestimonials::route('/')];
    }
}
