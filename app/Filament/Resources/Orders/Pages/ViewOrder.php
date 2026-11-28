<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Jobs\SendReminderSms;
use App\Models\OrderReminderLog;
use App\Notifications\Reminder;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification as NotificationsNotification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Group;
use Illuminate\Support\Facades\Notification;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('completed')
                ->label('Mark as completed')
                ->visible(fn(): bool => $this->record?->status !== 'completed')
                ->modalHeading('Update Order Status')
                ->modalSubmitActionLabel('Update')
                ->schema([
                    Group::make()->schema([
                        Hidden::make('grand_total')
                            ->dehydrated(false),
                        Hidden::make('existing_paid_total')
                            ->dehydrated(false),
                        Hidden::make('existing_due_total')
                            ->dehydrated(false),

                        Select::make('status')
                            ->label('Status')
                            ->options(hcGetLang('order_status'))
                            ->native(false)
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
                            })->reactive(),
                        TextInput::make('due_total')
                            ->label('Due Amount')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->disabled()->reactive()
                            ->dehydrated(),
                        ToggleButtons::make('payment_status')
                            ->label('Payment Status')
                            ->options(hcGetLang('payment_status'))
                            ->inline()
                            ->required(),
                        Select::make('payment_method')
                            ->label('Payment Method')
                            ->options(hcGetLang('payment_method'))
                            ->native(false),
                        TextInput::make('paid_total')
                            ->label('Paid Amount')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->afterStateUpdated(function (callable $get, callable $set, $state): void {
                                $grandTotal = (float) ($get('grand_total') ?? 0);
                                $existingPaid = (float) ($get('existing_paid_total') ?? 0);
                                $paidTotal = (float) ($state ?? 0);
                                $totalPaid = $existingPaid + $paidTotal;
                                $set('due_total', max($grandTotal - $totalPaid, 0));
                            })
                            ->rule(function (callable $get) {
                                return function (string $attribute, $value, callable $fail) use ($get): void {
                                    $existingDue = (float) ($get('existing_due_total') ?? 0);
                                    if ((float) $value > $existingDue) {
                                        $fail('Paid amount cannot be greater than due amount.');
                                    }
                                };
                            }),

                    ])->columns(3),
                ])
                ->fillForm(function (): array {
                    $order = $this->record;
                    return [
                        'grand_total' => $order->grand_total,
                        'existing_paid_total' => $order->paid_total,
                        'existing_due_total' => $order->due_total,
                        'status' => $order->status,
                        'payment_status' => $order->payment_status,
                        'payment_method' => $order->payment_method,
                        'paid_total' => 0,
                        'due_total' => $order->due_total,
                    ];
                })
                ->action(function (array $data): void {
                    $order = $this->record->loadMissing('customer');
                    $existingPaid = (float) ($data['existing_paid_total'] ?? $order->paid_total);
                    $paidTotal = $existingPaid + (float) ($data['paid_total'] ?? 0);
                    $grandTotal = (float) ($order->grand_total ?? 0);
                    $dueTotal = max($grandTotal - $paidTotal, 0);

                    $order->fill([
                        'status' => $data['status'] ?? $order->status,
                        'payment_status' => $data['payment_status'] ?? $order->payment_status,
                        'payment_method' => $data['payment_method'] ?? $order->payment_method,
                        'paid_total' => $paidTotal,
                        'due_total' => $dueTotal,
                    ]);
                    $order->save();
                })->icon('heroicon-m-check-circle')->color('success'),
            Action::make('sendReminder')
                ->label('Send Reminder')
                ->action(function (): void {
                    $order = $this->record->loadMissing('customer');
                    $customer = $order->customer;

                    if (! $customer) {
                        return;
                    }

                    $reminder = new Reminder($order);
                    $channels = [];
                    $status = true;

                    if ($customer->email) {
                        try {
                            Notification::route('mail', $customer->email)->notify($reminder);
                            $channels[] = 'mail';
                        } catch (\Throwable $e) {
                            $status = false;
                        }
                    }

                    if ($customer->secondary_phone) {
                        try {
                            SendReminderSms::dispatch($order->getKey(), '+91' . $customer->secondary_phone);
                            $channels[] = 'sms';
                        } catch (\Throwable $e) {
                            $status = false;
                        }
                    }

                    if ($channels) {
                        OrderReminderLog::create([
                            'order_id' => $order->getKey(),
                            'channels' => $channels,
                            'status' => $status,
                            'sent_at' => now(),
                        ]);
                    }

                    NotificationsNotification::make('Send')->title('Reminder sent.')->success()->send();
                })->requiresConfirmation()->icon('heroicon-m-bell-alert'),
            DeleteAction::make()->icon('heroicon-m-trash'),
            EditAction::make()->icon('heroicon-m-pencil-square'),
        ];
    }
}
