<?php

namespace App\Http\Requests\Api;

use App\Enums\ProductSort;
use App\Enums\PurificationTechnology;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Accept both ?technology=RO,UV and ?technology[]=RO
        foreach (['technology', 'capacity'] as $key) {
            if (is_string($this->input($key))) {
                $this->merge([$key => array_values(array_filter(explode(',', $this->input($key))))]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:120'],
            'technology' => ['nullable', 'array', 'max:10'],
            'technology.*' => ['string', Rule::in(PurificationTechnology::values())],
            'capacity' => ['nullable', 'array', 'max:20'],
            'capacity.*' => ['string', 'max:30'],
            'in_stock' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
            'sort' => ['nullable', Rule::enum(ProductSort::class)],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:60'],
        ];
    }
}
