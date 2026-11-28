<?php

namespace App\Filament\Resources\Enquiries;

use App\Enums\EnquiryStatus;
use App\Enums\EnquiryType;
use App\Filament\Resources\Enquiries\Pages\ListEnquiries;
use App\Filament\Resources\Enquiries\Pages\ViewEnquiry;
use App\Models\Enquiry;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class EnquiryResource extends Resource
{
    protected static ?string $model = Enquiry::class;

    protected static ?string $navigationLabel = 'Enquiries & Bookings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Leads';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('status', EnquiryStatus::NEW)->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'New, not yet contacted';
    }

    public static function canCreate(): bool
    {
        return false; // Enquiries only come from the website.
    }

    public static function canDelete(Model $record): bool
    {
        return hcIsAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return hcIsAdmin();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['reference', 'name', 'phone', 'email'];
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Customer')->columnSpan(['default' => 3, 'lg' => 2])->columns(2)->schema([
                TextEntry::make('name')->weight('bold'),
                TextEntry::make('phone')->placeholder('—')->copyable()->url(fn (Enquiry $r) => $r->phone ? "tel:{$r->phone}" : null),
                TextEntry::make('email')->placeholder('—')->copyable()->url(fn (Enquiry $r) => $r->email ? "mailto:{$r->email}" : null),
                TextEntry::make('subject')->placeholder('—'),
                TextEntry::make('message')->placeholder('—')->columnSpanFull()->prose(),
            ]),
            Section::make('Status')->columnSpan(['default' => 3, 'lg' => 1])->schema([
                TextEntry::make('reference')->copyable()->weight('bold'),
                TextEntry::make('type')->badge(),
                TextEntry::make('status')->badge(),
                TextEntry::make('created_at')->label('Received')->dateTime(hcGlobalDateTimeFormat()),
                TextEntry::make('contacted_at')->dateTime(hcGlobalDateTimeFormat())->placeholder('Not yet'),
            ]),
            Section::make('Service Booking')->columnSpan(['default' => 3, 'lg' => 2])->columns(3)
                ->visible(fn (Enquiry $r) => $r->type === EnquiryType::SERVICE_BOOKING)
                ->schema([
                    TextEntry::make('service.name')->label('Service'),
                    TextEntry::make('preferred_date')->date(hcGlobalDateFormat()),
                    TextEntry::make('time_slot'),
                    TextEntry::make('address')->columnSpan(2),
                    TextEntry::make('city')->formatStateUsing(fn ($state, Enquiry $r) => trim("{$state} - {$r->pincode}", ' -')),
                ]),
            Section::make('Product')->columnSpan(['default' => 3, 'lg' => 2])
                ->visible(fn (Enquiry $r) => filled($r->product_id))
                ->schema([TextEntry::make('product.name')->label('Interested in')]),
            Section::make('Internal')->columnSpan(['default' => 3, 'lg' => 1])->collapsible()->schema([
                TextEntry::make('admin_notes')->placeholder('No notes yet')->prose(),
                TextEntry::make('source_url')->placeholder('—')->limit(40),
                TextEntry::make('ip_address')->label('IP')->placeholder('—'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->searchable()->copyable()->weight('medium')->size('sm'),
                TextColumn::make('type')->badge()->sortable(),
                TextColumn::make('name')->searchable(['name', 'phone', 'email'])
                    ->description(fn (Enquiry $r) => $r->phone ?: $r->email),
                TextColumn::make('subject')->label('About')->limit(40)->placeholder('—')
                    ->description(fn (Enquiry $r) => $r->preferred_date ? $r->preferred_date->format('d M') . ' · ' . $r->time_slot : null),
                TextColumn::make('city')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('created_at')->label('Received')->since()->sortable()
                    ->tooltip(fn (Enquiry $r) => $r->created_at?->format(hcGlobalDateTimeFormat())),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('type')->options(EnquiryType::class),
                SelectFilter::make('status')->options(EnquiryStatus::class)->multiple(),
                Filter::make('created_at')->schema([
                    DatePicker::make('from')->native(false),
                    DatePicker::make('until')->native(false),
                ])->query(fn (Builder $query, array $data) => $query
                    ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                    ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('whatsapp')->icon('heroicon-m-chat-bubble-left-ellipsis')->iconButton()->color('success')
                    ->visible(fn (Enquiry $r) => filled($r->phone))
                    ->url(fn (Enquiry $r) => $r->whatsappUrl(), shouldOpenInNewTab: true),
                static::updateStatusAction()->iconButton(),
                ViewAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markContacted')->label('Mark contacted')->icon('heroicon-m-check')
                        ->action(fn (Collection $records) => $records->each->update(['status' => EnquiryStatus::CONTACTED]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('markSpam')->label('Mark as spam')->icon('heroicon-m-no-symbol')->color('gray')
                        ->action(fn (Collection $records) => $records->each->update(['status' => EnquiryStatus::SPAM]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function updateStatusAction(): Action
    {
        return Action::make('updateStatus')
            ->label('Update status')
            ->icon('heroicon-m-pencil-square')
            ->fillForm(fn (Enquiry $record) => ['status' => $record->status, 'admin_notes' => $record->admin_notes])
            ->schema([
                Select::make('status')->options(EnquiryStatus::class)->required()->native(false),
                Textarea::make('admin_notes')->label('Internal notes')->maxLength(2000)->rows(4),
            ])
            ->action(function (Enquiry $record, array $data) {
                $record->update($data);
                Notification::make()->success()->title("{$record->reference} updated")->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEnquiries::route('/'),
            'view' => ViewEnquiry::route('/{record}'),
        ];
    }
}
