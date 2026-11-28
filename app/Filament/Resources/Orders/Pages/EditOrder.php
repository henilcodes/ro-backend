<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    // protected function mutateFormDataBeforeSave(array $data): array
    // {
    //     $items = $data['items'] ?? [];
    //     $subtotal = 0.0;
    //     $discountTotal = 0.0;
    //     $taxTotal = 0.0;

    //     foreach ($items as $index => $item) {
    //         $quantity = (float) ($item['quantity'] ?? 0);
    //         $price = (float) ($item['selling_price'] ?? 0);
    //         $discount = (float) ($item['discount_total'] ?? 0);
    //         $taxRate = (float) ($item['tax_rate'] ?? 0);

    //         $lineBase = $quantity * $price;
    //         $lineDiscount = min($discount, $lineBase);
    //         $taxableBase = max($lineBase - $lineDiscount, 0);
    //         $lineTax = $taxableBase * ($taxRate / 100);
    //         $lineSubtotal = $taxableBase + $lineTax;

    //         $subtotal += $lineBase;
    //         $discountTotal += $lineDiscount;
    //         $taxTotal += $lineTax;

    //         $items[$index]['subtotal'] = round($lineSubtotal, 2);
    //     }

    //     $paidTotal = (float) ($data['paid_total'] ?? 0);
    //     $grandTotal = ($subtotal - $discountTotal) + $taxTotal;
    //     $dueTotal = $grandTotal - $paidTotal;

    //     $data['items'] = $items;
    //     $data['subtotal'] = round($subtotal, 2);
    //     $data['discount_total'] = round($discountTotal, 2);
    //     $data['tax_total'] = round($taxTotal, 2);
    //     $data['grand_total'] = round($grandTotal, 2);
    //     $data['due_total'] = round($dueTotal, 2);

    //     return $data;
    // }

    protected function getHeaderActions(): array
    {
        return [];
    }
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->record]);
    }
}
