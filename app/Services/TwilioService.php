<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class TwilioService
{
    protected $client;
    protected $from;
    protected $whatsappFrom;
    protected $whatsappTamplates = [
        'service_reminder' => 'HXb6117ea74e0128643ac1caa93748cbb8',
    ];

    protected $whatsappTamplatesIsActive = [
        //Not Work IS : false
        'service_reminder' => true,
    ];

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $this->from = config('services.twilio.from');
        $this->whatsappFrom = config('services.twilio.whatsapp_from');
    }

    public function sendSms($to, $message)
    {
        try {
            if (! $to || ! $message || ! $this->from) {
                Log::warning('SMS skipped due to missing Twilio data.', [
                    'to' => $to,
                    'has_message' => (bool) $message,
                    'has_from' => (bool) $this->from,
                ]);
                return;
            }

            $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $message,
            ]);
        } catch (\Throwable $th) {
            Log::error('Failed to send SMS. Please try again later.', [
                'error' => $th->getMessage(),
            ]);
        }
    }

    public function sendWhatsApp($to, $template, $variables = [])
    {
        if ($this->whatsappTamplatesIsActive[$template] && isset($this->whatsappTamplates[$template])) {
            try {
                $this->client->messages->create(
                    "whatsapp:$to",
                    [
                        'from' => $this->whatsappFrom,
                        'contentSid' => $this->whatsappTamplates[$template],
                        'contentVariables' => json_encode($variables)
                    ]
                );
            } catch (\Throwable $th) {
                Log::error($th->getMessage() . $template, json_encode($variables));
            }
        }
    }
}
