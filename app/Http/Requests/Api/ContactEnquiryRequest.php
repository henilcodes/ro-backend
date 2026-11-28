<?php

namespace App\Http\Requests\Api;

class ContactEnquiryRequest extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80', self::NAME_REGEX],
            'email' => ['required', 'email:rfc', 'max:120'],
            'phone' => ['nullable', 'string', self::PHONE_REGEX],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'product_id' => ['nullable', 'uuid', 'exists:products,id'],
            ...$this->commonRules(),
        ];
    }
}
