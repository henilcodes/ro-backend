<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Service */
class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'icon' => $this->icon?->value,
            'image' => hcMediaUrl($this->image),
            'price_label' => $this->price_label,
            'duration' => $this->duration,
            'features' => array_values(array_filter($this->features ?? [])),
            'is_bookable' => $this->is_bookable,
        ];
    }
}
