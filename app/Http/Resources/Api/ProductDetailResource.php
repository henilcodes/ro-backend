<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;

/** @mixin \App\Models\Product */
class ProductDetailResource extends ProductResource
{
    public function toArray(Request $request): array
    {
        $brochure = $this->relationLoaded('brochure') ? $this->brochure : null;

        return array_merge(parent::toArray($request), [
            'description' => $this->description,
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'features' => array_values(array_filter($this->features ?? [])),
            'specifications' => collect($this->specifications ?? [])
                ->map(fn ($value, $label) => ['label' => (string) $label, 'value' => (string) $value])
                ->values(),
            'brochure' => $brochure ? new CatalogResource($brochure) : null,
            'seo' => [
                'title' => $this->meta_title,
                'description' => $this->meta_description ?: $this->short_description,
            ],
        ]);
    }
}
