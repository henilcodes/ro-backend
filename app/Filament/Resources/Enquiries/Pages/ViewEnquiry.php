<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEnquiry extends ViewRecord
{
    protected static string $resource = EnquiryResource::class;

    public function getTitle(): string
    {
        return "Enquiry {$this->getRecord()->reference}";
    }

    protected function getHeaderActions(): array
    {
        /** @var Enquiry $record */
        $record = $this->getRecord();

        return [
            Action::make('whatsapp')->label('WhatsApp')->icon('heroicon-m-chat-bubble-left-ellipsis')->color('success')
                ->visible(filled($record->phone))->url($record->whatsappUrl(), shouldOpenInNewTab: true),
            Action::make('call')->label('Call')->icon('heroicon-m-phone')->color('gray')
                ->visible(filled($record->phone))->url("tel:{$record->phone}"),
            Action::make('email')->label('Email')->icon('heroicon-m-envelope')->color('gray')
                ->visible(filled($record->email))->url("mailto:{$record->email}?subject=" . rawurlencode("Re: {$record->reference}")),
            EnquiryResource::updateStatusAction()->button(),
            DeleteAction::make(),
        ];
    }
}
