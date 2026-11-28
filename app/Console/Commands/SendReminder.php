<?php

namespace App\Console\Commands;

use App\Jobs\SendReminderSms;
use App\Models\Order;
use App\Models\OrderReminderLog;
use App\Notifications\Reminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class SendReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->toDateString();

        $baseQuery = Order::select('id', 'code', 'customer_id', 'ordered_at', 'reminder_interval', 'last_reminder_at')
            ->with(['customer' => fn($q) => $q->select('id', 'name', 'email', 'secondary_phone')])
            ->whereHas('customer', fn($q) => $q->where('status', true))
            ->where('reminder_interval', '>', 0)
            ->where(function ($q) use ($today) {
                $q->whereNull('last_reminder_at')
                    ->whereRaw('DATE_ADD(ordered_at, INTERVAL reminder_interval MONTH) <= ?', [$today])
                    ->orWhere(function ($q) use ($today) {
                        $q->whereNotNull('last_reminder_at')
                            ->whereRaw('DATE_ADD(last_reminder_at, INTERVAL reminder_interval MONTH) <= ?', [$today]);
                    });
            });

        $sentAt = now();

        $baseQuery->chunkById(50, function ($orders) use ($sentAt) {
            $sentIds = [];

            foreach ($orders as $order) {
                try {
                    $customer = $order->customer->where('status', true)->first();
                    $this->info("Sending reminder for Order ID: {$order->id}, Customer ID: " . ($customer ? $customer->id : 'N/A'));
                    if ($customer) {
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
                    }
                    $sentIds[] = $order->id;
                } catch (\Throwable $e) {
                    Log::error('Reminder send failed.', [
                        'order_id' => $order->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            if ($sentIds) {
                Order::whereIn('id', $sentIds)->update(['last_reminder_at' => $sentAt]);
            }
            $this->info("Reminder sent. " . json_encode($sentIds));
        });
    }
}
