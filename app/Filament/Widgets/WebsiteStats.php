<?php

namespace App\Filament\Widgets;

use App\Enums\EnquiryStatus;
use App\Enums\EnquiryType;
use App\Filament\Resources\Catalogs\CatalogResource;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Models\Catalog;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class WebsiteStats extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected ?string $heading = 'Website';

    protected function getStats(): array
    {
        $since = now()->startOfMonth();

        return [
            Stat::make('New enquiries', Enquiry::query()->where('status', EnquiryStatus::NEW)->count())
                ->description('Waiting for a reply')->color('danger')->icon(Heroicon::InboxArrowDown)
                ->chart($this->daily(fn () => Enquiry::query()))
                ->url(EnquiryResource::getUrl('index')),
            Stat::make('Service bookings', Enquiry::query()->where('type', EnquiryType::SERVICE_BOOKING)->where('created_at', '>=', $since)->count())
                ->description('This month')->color('warning')->icon(Heroicon::WrenchScrewdriver)
                ->chart($this->daily(fn () => Enquiry::query()->where('type', EnquiryType::SERVICE_BOOKING)))
                ->url(EnquiryResource::getUrl('index', ['activeTab' => 'bookings'])),
            Stat::make('Newsletter', NewsletterSubscriber::query()->where('status', true)->count())
                ->description('Active subscribers')->color('info')->icon(Heroicon::EnvelopeOpen)
                ->url(NewsletterSubscriberResource::getUrl('index')),
            Stat::make('Catalog downloads', (int) Catalog::query()->sum('download_count'))
                ->description('All time')->color('success')->icon(Heroicon::DocumentArrowDown)
                ->url(CatalogResource::getUrl('index')),
        ];
    }

    /** Last 7 days of counts for the sparkline. */
    private function daily(callable $query): array
    {
        $start = Carbon::now()->subDays(6)->startOfDay();
        $counts = $query()->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');

        return collect(range(0, 6))->map(fn ($i) => (int) ($counts[$start->copy()->addDays($i)->toDateString()] ?? 0))->all();
    }
}
