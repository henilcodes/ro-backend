<?php

namespace App\Filament\Resources\NewsletterSubscribers\Pages;

use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Models\NewsletterSubscriber;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageNewsletterSubscribers extends ManageRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')->label('Export CSV')->icon('heroicon-m-arrow-down-tray')->color('gray')
                ->action(fn (): StreamedResponse => response()->streamDownload(function () {
                    $out = fopen('php://output', 'w');
                    fputcsv($out, ['email', 'subscribed', 'subscribed_on']);
                    NewsletterSubscriber::query()->orderBy('created_at')->each(fn ($s) => fputcsv($out, [
                        $s->email, $s->status ? 'yes' : 'no', $s->created_at?->toDateTimeString(),
                    ]));
                    fclose($out);
                }, 'newsletter-subscribers-' . now()->format('Y-m-d') . '.csv')),
        ];
    }
}
