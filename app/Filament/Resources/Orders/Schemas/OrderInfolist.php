<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Product;
use App\Models\Service;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $money = fn($state) => $state === null ? '-' : '₹ ' . number_format((float) $state, 2);

        return $schema
            ->components([
                Section::make('Order Details')->schema([
                    TextEntry::make('code')->label('Order Code')->placeholder('-'),
                    TextEntry::make('customer.name')->label('Customer')->placeholder('-'),
                    TextEntry::make('ordered_at')->dateTime(hcGlobalDateFormat())->placeholder('-'),
                    TextEntry::make('status')->badge()->color(fn(string $state): string => match ($state) {
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'warning',
                    })->placeholder('-')->formatStateUsing(fn($state) => hcGetLang('order_status.' . $state)),
                    TextEntry::make('reminder_interval')->placeholder('-')->label('Remind Every')->suffix(' Month'),
                    TextEntry::make('last_reminder_at')->dateTime(hcGlobalDateFormat())->placeholder('-'),
                    TextEntry::make('payment_status')->label('Payment Status')->badge()->formatStateUsing(fn($state) => hcGetLang('payment_status.' . $state))
                        ->color(fn(string $state): string => $state === 'paid' ? 'success' : 'warning')->placeholder('-'),
                    TextEntry::make('payment_method')->label('Payment Method')->placeholder('-')->formatStateUsing(fn($state) => hcGetLang('payment_method.' . $state)),
                    TextEntry::make('notes')->placeholder('-')->columnSpanFull(),
                ])->columns(['default' => 2, 'md' => 3]),

                Section::make('Address')->schema([
                    TextEntry::make('addresses.title')->label('Title')->placeholder('-'),
                    TextEntry::make('addresses.receiver_name')->label('Receiver')->placeholder('-'),
                    TextEntry::make('addresses.receiver_phone')->label('Phone')->placeholder('-'),
                    TextEntry::make('addresses.postal_code')->label('Postal Code')->placeholder('-'),
                    TextEntry::make('addresses.street')->placeholder('-')->columnSpanFull()->label('Full Address'),
                    TextEntry::make('addresses.remark')->label('Remark')->placeholder('-')->columnSpanFull(),
                ])->columns(['default' => 2, 'md' => 4]),

                Section::make('Order Items')->schema([
                    RepeatableEntry::make('items')->hiddenLabel()->schema([
                        TextEntry::make('name')->label('Product')->placeholder('-')->columnSpan(['default' => 3, 'md' => 2]),
                        TextEntry::make('sku')->label('SKU')->placeholder('-'),
                        TextEntry::make('quantity')->placeholder('-'),
                        TextEntry::make('selling_price')->label('Price')->formatStateUsing($money),
                        TextEntry::make('discount_total')->label('Discount')->formatStateUsing($money),
                        TextEntry::make('tax_rate')->label('Tax %')->placeholder('-')->suffix('%'),
                        TextEntry::make('subtotal')->label('Sub Total')->formatStateUsing($money),
                    ])->columns(['default' => 3, 'md' => 8]),
                ])->columnSpanFull()->collapsible()->collapsed(),

                Section::make('Order Totals')->schema([
                    TextEntry::make('subtotal')->label('Sub Total')->formatStateUsing($money),
                    TextEntry::make('discount_total')->label('Discount')->formatStateUsing($money),
                    TextEntry::make('tax_total')->label('Tax Total')->formatStateUsing($money),
                ])->columns(['default' => 3, 'md' => 3]),

                Section::make('Order Totals')->schema([
                    TextEntry::make('grand_total')->label('Grand Total')->formatStateUsing($money),
                    TextEntry::make('paid_total')->label('Paid Total')->formatStateUsing($money),
                    TextEntry::make('due_total')->label('Due Total')->formatStateUsing($money),
                ])->columns(['default' => 3, 'md' => 3]),

                // Section::make('Notes & Activity')->schema([
                //     TextEntry::make('created_at')->dateTime(hcGlobalDateTimeFormat())->placeholder('-'),
                //     TextEntry::make('updated_at')->dateTime(hcGlobalDateTimeFormat())->placeholder('-'),
                // ])->columns(3)->collapsible()->collapsed(),
            ]);
    }
}
