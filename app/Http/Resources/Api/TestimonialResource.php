<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Testimonial */
class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'avatar' => hcMediaUrl($this->avatar),
            'rating' => $this->rating,
            'review' => $this->review,
            'product' => $this->product_label ?: $this->product?->name,
            'date' => $this->reviewed_at?->format('M Y'),
        ];
    }
}
