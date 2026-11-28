<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class ServiceBookingRequest extends PublicFormRequest
{
    public function rules(): array
    {
        $maxDays = (int) hcSetting('booking_max_days_ahead', 60);

        return [
            'service' => ['required', 'string', Rule::exists('services', 'slug')->where('status', true)->where('is_bookable', true)->whereNull('deleted_at')],
            'name' => ['required', 'string', 'min:2', 'max:80', self::NAME_REGEX],
            'phone' => ['required', 'string', self::PHONE_REGEX],
            'email' => ['nullable', 'email:rfc', 'max:120'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'city' => ['required', 'string', 'min:2', 'max:80'],
            'pincode' => ['required', 'digits:6'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:' . now()->addDays($maxDays)->toDateString()],
            'time_slot' => ['required', 'string', Rule::in((array) hcSetting('time_slots', []))],
            'message' => ['nullable', 'string', 'max:1000'],
            ...$this->commonRules(),
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'service.exists' => 'Please choose a valid service.',
            'pincode.digits' => 'Pincode must be exactly 6 digits.',
            'preferred_date.after_or_equal' => 'Please pick today or a future date.',
            'preferred_date.before_or_equal' => 'Bookings can only be made up to ' . hcSetting('booking_max_days_ahead', 60) . ' days ahead.',
            'time_slot.in' => 'Please choose one of the available time slots.',
        ];
    }
}
