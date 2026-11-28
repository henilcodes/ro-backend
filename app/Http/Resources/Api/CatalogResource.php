<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Catalog */
class CatalogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'type' => $this->type?->value,
            'type_label' => $this->type?->getLabel(),
            'description' => $this->description,
            'cover_image' => hcMediaUrl($this->cover_image),
            'file_type' => $this->extension(),
            'file_size' => $this->humanSize(),
            'download_count' => $this->download_count,
            // Goes through the API so downloads are counted.
            'download_url' => route('api.v1.catalogs.download', $this->slug),
        ];
    }
}
