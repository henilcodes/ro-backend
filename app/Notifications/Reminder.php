<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Reminder extends Notification implements ShouldQueue
{
    use Queueable;

    // Company & contact details
    private const COMPANY_NAME  = 'Pure Tech';
    private const CONTACT_NAME  = 'Service Team';
    private const CONTACT_PHONE = '+919724999528';

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get product names from order items
     */
    protected function productNames(): string
    {
        return $this->order->items
            ->pluck('name')
            ->filter()
            ->implode(', ') ?: 'N/A';
    }

    /**
     * Email message
     */
    public function toMail(object $notifiable): MailMessage
    {
        $name = $notifiable->name
            ?? ($notifiable->customer->name ?? 'Customer');

        return (new MailMessage)
            ->subject('It’s Time for Service – ' . self::COMPANY_NAME)
            ->greeting('Hello ' . $name . ',')
            ->line('We care about your health and safety.')
            ->line(
                'It’s time to service your ' .
                    $this->productNames() .
                    ' to keep your family healthy.'
            )
            ->line(
                'To book your service, please contact ' .
                    self::CONTACT_NAME .
                    ' at ' .
                    self::CONTACT_PHONE . '.'
            )
            ->line('Thank you for trusting  ' . self::COMPANY_NAME);
    }


    /**
     * SMS message
     */
    public function toSms(object $notifiable): string
    {
        return self::COMPANY_NAME . ': It’s time to service your ' .
            $this->productNames() .
            ' to keep your family healthy. ' .
            'Call ' . self::CONTACT_PHONE .
            ' to book now.';
    }

    /**
     * Array data
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'company'  => self::COMPANY_NAME,
            'products' => $this->productNames(),
            'contact'  => [
                'name'  => self::CONTACT_NAME,
                'phone' => self::CONTACT_PHONE,
            ],
            'sms_body' => $this->toSms($notifiable),
        ];
    }
}
