<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Enums\EnquiryStatus;
use App\Enums\EnquiryType;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListEnquiries extends ListRecords
{
    protected static string $resource = EnquiryResource::class;

    public function getTabs(): array
    {
        return [
            'open' => Tab::make('Open')->icon('heroicon-m-inbox')
                ->badge(Enquiry::query()->whereIn('status', EnquiryStatus::open())->count())->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', EnquiryStatus::open())),
            'bookings' => Tab::make('Service Bookings')->icon(EnquiryType::SERVICE_BOOKING->getIcon())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', EnquiryType::SERVICE_BOOKING)),
            'messages' => Tab::make('Messages')->icon(EnquiryType::CONTACT->getIcon())
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('type', [EnquiryType::CONTACT, EnquiryType::PRODUCT])),
            'completed' => Tab::make('Completed')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', EnquiryStatus::COMPLETED)),
            'all' => Tab::make('All'),
        ];
    }
}
