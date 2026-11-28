<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Address;
use App\Models\Customer;
use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        // Money helper
        $money = static fn($v): float => round((float) ($v ?? 0), 2);

        /**
         * Recalculate a single line item subtotal (stored in items.*.subtotal)
         * Formula:
         * lineBase = qty * price
         * lineDiscount capped to lineBase
         * taxable = lineBase - discount
         * tax = taxable * (taxRate/100)
         * lineTotal = taxable + tax
         */
        $updateLineSubtotal = function (callable $get, callable $set) use ($money): void {
            $quantity  = (float) ($get('quantity') ?? 0);
            $price     = (float) ($get('selling_price') ?? 0);
            $discount  = (float) ($get('discount_total') ?? 0);
            $taxRate   = (float) ($get('tax_rate') ?? 0);

            $lineBase     = max($quantity * $price, 0);
            $lineDiscount = min(max($discount, 0), $lineBase);
            $taxableBase  = max($lineBase - $lineDiscount, 0);

            $lineTax   = $money($taxableBase * ($taxRate / 100));
            $lineTotal = $money($taxableBase + $lineTax);

            $set('subtotal', $lineTotal);
        };

        /**
         * Recalculate order totals from items array
         * - subtotal: sum of (qty * price)
         * - discount_total: sum of per-line discount (capped)
         * - tax_total: sum of per-line tax
         * - grand_total: (subtotal - discount_total) + tax_total
         * - paid_total: clamped to [0, grand_total]
         * - due_total: grand_total - paid_total
         */
        $updateOrderTotalsFromItems = function (array $items, float $paidTotal, callable $set) use ($money): void {
            $subtotal = 0.0;
            $discountTotal = 0.0;
            $taxTotal = 0.0;

            foreach ($items as $item) {
                $qty      = (float) ($item['quantity'] ?? 0);
                $price    = (float) ($item['selling_price'] ?? 0);
                $discount = (float) ($item['discount_total'] ?? 0);
                $taxRate  = (float) ($item['tax_rate'] ?? 0);

                $lineBase     = max($qty * $price, 0);
                $lineDiscount = min(max($discount, 0), $lineBase);
                $taxableBase  = max($lineBase - $lineDiscount, 0);
                $lineTax      = $money($taxableBase * ($taxRate / 100));

                $subtotal      += $lineBase;
                $discountTotal += $lineDiscount;
                $taxTotal      += $lineTax;
            }

            $grandTotal = $money(($subtotal - $discountTotal) + $taxTotal);

            // Clamp paid within [0, grandTotal]
            $paidTotal = min(max($paidTotal, 0), $grandTotal);

            $dueTotal = $money($grandTotal - $paidTotal);

            $set('subtotal', $money($subtotal));
            $set('discount_total', $money($discountTotal));
            $set('tax_total', $money($taxTotal));
            $set('grand_total', $grandTotal);
            $set('paid_total', $paidTotal);
            $set('due_total', $dueTotal);
        };

        /**
         * Call this inside a repeater row.
         * - Updates that row subtotal
         * - Then updates parent totals using ../../ paths
         */
        $recalculateRowAndTotals = function (callable $get, callable $set) use (
            $updateLineSubtotal,
            $updateOrderTotalsFromItems
        ): void {
            // Update current row
            $updateLineSubtotal($get, $set);

            // Recalc parent totals
            $items = $get('../../items') ?? [];
            $paid  = (float) ($get('../../paid_total') ?? 0);

            $updateOrderTotalsFromItems($items, $paid, function (string $key, $value) use ($set) {
                $set("../../{$key}", $value);
            });
        };

        /**
         * Call this at order/root scope (outside repeater rows).
         * Use when items array changes due to add/remove/reorder.
         */
        $recalculateTotalsRoot = function (callable $get, callable $set) use ($updateOrderTotalsFromItems): void {
            $items = $get('items') ?? [];
            $paid  = (float) ($get('paid_total') ?? 0);

            $updateOrderTotalsFromItems($items, $paid, function (string $key, $value) use ($set) {
                $set($key, $value);
            });
        };

        return $schema
            ->components([
                Wizard::make([
                    Step::make('Order Details')->schema([
                        Section::make('Order Details')->schema([
                            Select::make('customer_id')
                                ->label('Customer')
                                ->relationship('customer', 'phone')
                                ->searchable()
                                ->preload()
                                ->reactive()
                                ->required()
                                ->afterStateUpdated(function (callable $set): void {
                                    $set('addresses', [
                                        'address_id' => null,
                                        'title' => null,
                                        'receiver_name' => null,
                                        'receiver_phone' => null,
                                        'street' => null,
                                        'postal_code' => null,
                                        'remark' => null,
                                    ]);
                                })
                                ->native(false),

                            Select::make('status')
                                ->native(false)
                                ->label('Status')
                                ->options(hcGetLang('order_status'))
                                ->default('pending')
                                ->required()
                                ->rule(function (callable $get) {
                                    return function (string $attribute, $value, callable $fail) use ($get): void {
                                        if ($value !== 'completed') {
                                            return;
                                        }
                                        if (($get('payment_status') ?? null) !== 'paid') {
                                            $fail('Completed orders must have payment status set to paid.');
                                        }
                                        if ($get('payment_method') === null) {
                                            $fail('Completed orders must have payment method set.');
                                        }
                                        if ((float) ($get('due_total') ?? 0) > 0) {
                                            $fail('Completed orders must have zero due total.');
                                        }
                                    };
                                }),

                            DatePicker::make('ordered_at')
                                ->label('Ordered at')
                                ->native(false)
                                ->seconds(false)
                                ->default(now()),

                            TextInput::make('reminder_interval')
                                ->prefix('Month')
                                ->label('Remind Every')
                                ->numeric()
                                ->minValue(1)->default(3)
                                ->maxValue(12),

                            DatePicker::make('last_reminder_at')
                                ->visibleOn('edit')
                                ->label('Last Reminder at')
                                ->native(false)
                                ->seconds(false)
                                ->helperText('When the last reminder was sent.')
                                ->disabled(false),

                        ])->columns(2),

                        Section::make('Payment')->schema([
                            ToggleButtons::make('payment_status')
                                ->label('Payment Status')
                                ->options(hcGetLang('payment_status'))
                                ->inline()
                                ->default('unpaid')
                                ->required(),

                            Select::make('payment_method')
                                ->label('Payment Method')
                                ->default('upi')
                                ->options(hcGetLang('payment_method'))
                                ->native(false),
                        ])->columns(2),

                    ])->columns(2),

                    Step::make('Order Items')->schema([
                        Repeater::make('items')
                            ->hiddenLabel()
                            ->relationship()
                            ->schema([
                                Select::make('product_id')->label('Product')
                                    ->options(fn() => Product::query()->orderBy('name')->pluck('name', 'id')->all())
                                    ->searchable()->preload()->required()
                                    ->reactive()->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) use ($recalculateRowAndTotals) {
                                        if (! $state) {
                                            $set('name', null);
                                            $set('sku', null);
                                            $set('cost_price', 0);
                                            $set('selling_price', 0);
                                            $set('quantity', 0);
                                            $recalculateRowAndTotals($get, $set);
                                            return;
                                        }

                                        $model = Product::find($state);
                                        if (! $model) {
                                            return;
                                        }

                                        $set('name', $model->name);
                                        $set('sku', $model->sku ?? $model->slug ?? $model->id);
                                        $set('cost_price', $model->cost_price ?? 0);
                                        $set('selling_price', $model->selling_price ?? 0);

                                        if (! $get('quantity')) {
                                            $set('quantity', 1);
                                        }

                                        $recalculateRowAndTotals($get, $set);
                                    })
                                    ->native(false)
                                    ->columnSpan(['default' => 2, 'md' => 2]),

                                Hidden::make('name')->required()->disabled()->dehydrated(),
                                Hidden::make('sku')->required()->disabled()->dehydrated(),
                                Hidden::make('cost_price')->required()->disabled()->dehydrated(),

                                TextInput::make('quantity')
                                    ->numeric()
                                    ->minValue(1)
                                    ->step(1)
                                    ->default(1)
                                    ->live(onBlur: true)
                                    ->required()
                                    ->afterStateUpdated(fn(callable $get, callable $set) => $recalculateRowAndTotals($get, $set)),

                                TextInput::make('selling_price')
                                    ->label('Selling')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->required()
                                    ->afterStateUpdated(fn(callable $get, callable $set) => $recalculateRowAndTotals($get, $set)),

                                Select::make('tax_rate')
                                    ->label('Tax %')
                                    ->options(hcGetLang('tax_rate'))
                                    ->default(0)
                                    ->required()
                                    ->reactive()
                                    ->native(false)
                                    ->afterStateUpdated(fn(callable $get, callable $set) => $recalculateRowAndTotals($get, $set)),

                                TextInput::make('discount_total')
                                    ->label('Discount')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->prefix('₹')
                                    ->required()
                                    ->maxValue(fn(callable $get) => max(
                                        (float) ($get('quantity') ?? 0) * (float) ($get('selling_price') ?? 0),
                                        0
                                    ))
                                    ->afterStateUpdated(fn(callable $get, callable $set) => $recalculateRowAndTotals($get, $set)),

                                TextInput::make('subtotal')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(['default' => 1, 'md' => 1]),
                            ])
                            ->columns(['default' => 2, 'md' => 7])
                            ->addActionLabel('Add Product')
                            ->minItems(1)
                            ->defaultItems(1)
                            ->reorderable()
                            // IMPORTANT: this fires when items array changes (add/remove/reorder)
                            // and ensures removing an item updates totals (including going to 0).
                            ->reactive()
                            ->afterStateUpdated(fn(callable $get, callable $set) => $recalculateTotalsRoot($get, $set)),
                    ]),

                    Step::make('Address')->schema([
                        Section::make('Address')
                            ->relationship('addresses')
                            ->schema([
                                Select::make('address_id')
                                    ->label('Customer Address')
                                    ->options(function (callable $get) {
                                        $customerId = $get('../customer_id');
                                        if (! $customerId) {
                                            return [];
                                        }

                                        return Customer::query()
                                            ->with('addresses')
                                            ->find($customerId)
                                            ?->addresses
                                            ->sortBy('title')
                                            ->pluck('title', 'id')
                                            ->all() ?? [];
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if (! $state) {
                                            $set('title', null);
                                            $set('receiver_name', null);
                                            $set('receiver_phone', null);
                                            $set('street', null);
                                            $set('postal_code', null);
                                            $set('remark', null);
                                            return;
                                        }

                                        $address = Address::find($state);
                                        if (! $address) {
                                            return;
                                        }

                                        $set('title', $address->title);
                                        $set('receiver_name', $address->receiver_name);
                                        $set('receiver_phone', $address->receiver_phone);
                                        $set('street', $address->street);
                                        $set('postal_code', $address->postal_code);
                                        $set('remark', $address->remark);
                                    })
                                    ->required()
                                    ->native(false)
                                    ->columnSpan(['default' => 2, 'md' => 1]),

                                TextInput::make('title')->label('Title')->dehydrated()->disabled(),
                                TextInput::make('receiver_name')->required()->dehydrated()->disabled(),
                                TextInput::make('receiver_phone')->tel()->required()->dehydrated()->disabled(),
                                TextInput::make('postal_code')->numeric()->maxLength(6)->required(false)->dehydrated()->disabled(),
                                Textarea::make('street')->required()->columnSpanFull()->dehydrated()->disabled()->label('Full Address'),
                                Textarea::make('remark')->columnSpanFull()->trim()->autosize()->dehydrated(),
                            ])
                            ->columns(['default' => 2, 'md' => 5])
                            ->description('Select a customer to load the address details.'),
                    ]),

                    Step::make('Totals')->schema([
                        Section::make('Totals')->schema([
                            TextInput::make('subtotal')->label('Subtotal')->numeric()->minValue(0)->step(0.01)->default(0)->prefix('₹')->disabled()->dehydrated(),
                            TextInput::make('discount_total')->label('Discount')->numeric()->minValue(0)->step(0.01)->default(0)->prefix('₹')->disabled()->dehydrated(),
                            TextInput::make('tax_total')->label('Tax')->numeric()->minValue(0)->step(0.01)->default(0)->prefix('₹')->disabled()->dehydrated(),
                            TextInput::make('grand_total')->label('Grand Total')->numeric()->minValue(0)->step(0.01)->default(0)->prefix('₹')->disabled()->dehydrated(),

                            TextInput::make('paid_total')
                                ->label('Paid Total')
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01)
                                ->default(0)
                                ->prefix('₹')
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn(callable $get, callable $set) => $recalculateTotalsRoot($get, $set))
                                ->maxValue(fn(callable $get) => (float) ($get('grand_total') ?? 0)),

                            TextInput::make('due_total')->label('Due Total')->numeric()->minValue(0)->step(0.01)->default(0)->prefix('₹')->disabled()->dehydrated(),
                        ])->columns(['default' => 2, 'md' => 6]),

                        Section::make('Notes')->schema([
                            Textarea::make('notes')
                                ->maxLength(5000)
                                ->columnSpanFull()
                                ->trim()
                                ->autosize()
                                ->helperText('Optional internal notes for fulfillment or follow-up.'),
                        ]),
                    ]),
                ])->columnSpanFull()->skippable(fn($operation) => $operation == 'edit'),
            ]);
    }
}
