<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\EnquiryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ContactEnquiryRequest;
use App\Http\Requests\Api\NewsletterRequest;
use App\Http\Requests\Api\ServiceBookingRequest;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Service;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Http\JsonResponse;
use Throwable;

class EnquiryController extends Controller
{
    public function contact(ContactEnquiryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $enquiry = Enquiry::create([
            'type' => filled($data['product_id'] ?? null) ? EnquiryType::PRODUCT : EnquiryType::CONTACT,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $request->normalisedPhone(),
            'subject' => $data['subject'],
            'message' => $data['message'],
            'product_id' => $data['product_id'] ?? null,
            ...$request->meta(),
        ]);

        $this->notifyAdmins($enquiry);

        return response()->json([
            'message' => hcSetting('contact_success_message'),
            'data' => ['reference' => $enquiry->reference],
        ], 201);
    }

    public function serviceBooking(ServiceBookingRequest $request): JsonResponse
    {
        $data = $request->validated();
        $service = Service::query()->where('slug', $data['service'])->firstOrFail();

        $enquiry = Enquiry::create([
            'type' => EnquiryType::SERVICE_BOOKING,
            'service_id' => $service->id,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $request->normalisedPhone(),
            'subject' => $service->name,
            'message' => $data['message'] ?? null,
            'address' => $data['address'],
            'city' => $data['city'],
            'pincode' => $data['pincode'],
            'preferred_date' => $data['preferred_date'],
            'time_slot' => $data['time_slot'],
            ...$request->meta(),
        ]);

        $this->notifyAdmins($enquiry);

        return response()->json([
            'message' => hcSetting('booking_success_message'),
            'data' => [
                'reference' => $enquiry->reference,
                'service' => $service->name,
                'preferred_date' => $enquiry->preferred_date->toDateString(),
                'time_slot' => $enquiry->time_slot,
            ],
        ], 201);
    }

    public function newsletter(NewsletterRequest $request): JsonResponse
    {
        $email = strtolower($request->validated('email'));

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $email]);
        $alreadyActive = $subscriber->exists && $subscriber->status;
        $subscriber->fill(['status' => true, 'unsubscribed_at' => null, 'ip_address' => $request->ip()])->save();

        return response()->json([
            'message' => $alreadyActive ? "You're already subscribed — thank you!" : 'Subscribed! Watch your inbox for offers and updates.',
        ], $alreadyActive ? 200 : 201);
    }

    /** Bell notification in the Filament panel for every admin. */
    private function notifyAdmins(Enquiry $enquiry): void
    {
        try {
            $admins = User::query()->where('role', 'admin')->get();

            Notification::make()
                ->title("New {$enquiry->type->getLabel()}: {$enquiry->name}")
                ->body(trim(($enquiry->subject ? "{$enquiry->subject} · " : '') . ($enquiry->phone ?? $enquiry->email)))
                ->icon($enquiry->type->getIcon())
                ->iconColor('primary')
                ->sendToDatabase($admins);
        } catch (Throwable $e) {
            report($e); // Never fail the visitor's submission because of a notification issue.
        }
    }
}
