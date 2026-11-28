<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestEnquiries extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest enquiries';

    public function table(Table $table): Table
    {
        return $table
            ->query(Enquiry::query()->whereIn('status', \App\Enums\EnquiryStatus::open())->latest()->limit(8))
            ->paginated(false)
            ->columns([
                TextColumn::make('reference')->weight('medium'),
                TextColumn::make('type')->badge(),
                TextColumn::make('name')->description(fn (Enquiry $r) => $r->phone ?: $r->email),
                TextColumn::make('subject')->label('About')->limit(40)->placeholder('—'),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->since(),
            ])
            ->recordActions([
                Action::make('open')->icon('heroicon-m-eye')->iconButton()
                    ->url(fn (Enquiry $r) => EnquiryResource::getUrl('view', ['record' => $r])),
            ])
            ->emptyStateHeading('No open enquiries')
            ->emptyStateDescription('New website enquiries and bookings will appear here.');
    }
}
