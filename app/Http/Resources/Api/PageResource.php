<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Page */
class PageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'template' => $this->template->value,
            'path' => $this->path(),
            'body' => $this->body,
            'seo' => [
                'title' => $this->meta_title ?: $this->title . ' | ' . hcSetting('site_name'),
                'description' => $this->meta_description ?: hcSetting('meta_description'),
                'image' => hcMediaUrl($this->og_image ?: hcSetting('og_image')),
            ],
            'sections' => PageSectionResource::collection($this->whenLoaded('activeSections')),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
