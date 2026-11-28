<?php

namespace App\Jobs;

use App\Models\Order;
use App\Notifications\Reminder;
use App\Services\TwilioService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendReminderSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public string $orderId, public string $to) {}

    public function handle(TwilioService $twilio): void
    {
        if (! $this->to) {
            return;
        }

        $order = Order::with('customer')->find($this->orderId);

        if (! $order) {
            return;
        }

        $customer = $order->customer ?? (object) [];
        $message = (new Reminder($order))->toSms($customer);

        if (! $message) {
            return;
        }

        $twilio->sendSms($this->to, $message);
    }
}
