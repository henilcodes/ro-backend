<?php

namespace App\Http\Requests\Api;

class NewsletterRequest extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email:rfc', 'max:120'],
            ...$this->commonRules(),
        ];
    }
}
