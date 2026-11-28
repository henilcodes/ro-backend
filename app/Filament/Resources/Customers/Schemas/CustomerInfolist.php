<?php

namespace App\Filament\Resources\Customers\Schemas;

use App\Models\Customer;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer Details')->schema([
                    TextEntry::make('name')->placeholder('-'),
                    TextEntry::make('phone')->placeholder('-'),
                    TextEntry::make('secondary_phone')->placeholder('-'),
                    TextEntry::make('email')->label('Email address')->placeholder('-'),
                    IconEntry::make('status')->label('Active')->boolean(),
                    TextEntry::make('created_at')->dateTime(hcGlobalDateTimeFormat())->placeholder('-'),
                    TextEntry::make('updated_at')->dateTime(hcGlobalDateTimeFormat())->placeholder('-'),
                    TextEntry::make('notes')->placeholder('-')->columnSpanFull(),
                ])->columns(4)->columnSpanFull(),

                // Section::make('Preferences')->schema([
                //     KeyValueEntry::make('preferences')->label('Preferences')->state(function (Customer $record): array {
                //         $preferences = $record->preferences[0] ?? [];
                //         return [
                //             'Email Notifications' => ($preferences['email_notifications'] ?? false) ? 'Yes' : 'No',
                //             'SMS Notifications' => ($preferences['sms_notifications'] ?? false) ? 'Yes' : 'No',
                //             'WhatsApp Notifications' => ($preferences['whatsapp_notifications'] ?? false) ? 'Yes' : 'No',
                //         ];
                //     })->columnSpanFull(),
                // ])->columns(2),
            ]);
    }
}
