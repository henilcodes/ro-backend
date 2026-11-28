<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base for unauthenticated website forms.
 * Includes a honeypot field (`website`) that real users never fill in.
 */
abstract class PublicFormRequest extends FormRequest
{
    /** Letters, spaces, dots, apostrophes and hyphens. */
    protected const NAME_REGEX = "regex:/^[\pL\s.'-]+$/u";

    /** 10-digit Indian mobile, optionally with +91 / 0 prefix, spaces or dashes. */
    protected const PHONE_REGEX = 'regex:/^(?:\+?91[\s-]?|0)?[6-9]\d{4}[\s-]?\d{5}$/';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect($this->all())
            ->map(fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value)
            ->all());
    }

    protected function commonRules(): array
    {
        return [
            'website' => ['nullable', 'prohibited'],
            'source_url' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name may only contain letters, spaces, dots and hyphens.',
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'website.prohibited' => 'Spam detected.',
        ];
    }

    /** Normalised 10-digit phone (or null). */
    public function normalisedPhone(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->validated('phone'));

        return $digits ? substr($digits, -10) : null;
    }

    public function meta(): array
    {
        return [
            'source_url' => $this->validated('source_url'),
            'ip_address' => $this->ip(),
            'user_agent' => substr((string) $this->userAgent(), 0, 255),
        ];
    }
}
