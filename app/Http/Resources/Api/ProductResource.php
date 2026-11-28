<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Product card / listing payload.
 *
 * @mixin \App\Models\Product
 */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $category = $this->relationLoaded('categories') ? $this->categories->first() : null;
        $showPrices = (bool) hcSetting('show_prices', false);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'name' => $this->name,
            'short_description' => $this->short_description,
            'category' => $category ? ['name' => $category->name, 'slug' => $category->slug] : null,
            'images' => collect($this->images ?? [])->map(fn ($p) => hcMediaUrl($p))->filter()->values(),
            'technologies' => array_values($this->technologies ?? []),
            'capacity' => $this->capacity,
            'warranty' => $this->warranty,
            'installation_included' => $this->installation_included,
            'in_stock' => $this->in_stock,
            'is_featured' => $this->is_featured,
            'rating' => (float) $this->rating,
            'review_count' => (int) $this->review_count,
            // Prices are only exposed when the admin enables "Show prices" in Site Settings.
            'price' => $showPrices ? (float) $this->selling_price : null,
            'mrp' => $showPrices && $this->mrp ? (float) $this->mrp : null,
            'discount_percent' => $showPrices ? $this->discount_percent : null,
        ];
    }
}
