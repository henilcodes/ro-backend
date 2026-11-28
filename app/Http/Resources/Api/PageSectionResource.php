<?php

namespace App\Http\Resources\Api;

use App\Enums\SectionType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\PageSection */
class PageSectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $type = $this->type;
        $settings = $this->settings ?? [];

        if ($limit = $type->recordLimit()) {
            $settings['limit'] = (int) max($limit[0], min($limit[1], $settings['limit'] ?? $limit[2]));
        }

        return [
            'id' => $this->id,
            'key' => $this->key,
            'type' => $type->value,
            'eyebrow' => $this->eyebrow,
            'title' => $this->title,
            'highlight' => $this->highlight,
            'subtitle' => $this->subtitle,
            'body' => $this->body,
            'icon' => $this->icon,
            'image' => hcMediaUrl($this->image),
            'cta' => $this->cta_label ? ['label' => $this->cta_label, 'link' => $this->cta_link] : null,
            'secondary_cta' => $this->secondary_cta_label
                ? ['label' => $this->secondary_cta_label, 'link' => $this->secondary_cta_link]
                : null,
            'items' => $type->hasItems() ? $this->formatItems($type) : [],
            'settings' => (object) $settings,
        ];
    }

    private function formatItems(SectionType $type): array
    {
        $allowed = array_keys($type->itemFields());

        return collect($this->items ?? [])
            ->take($type->maxItems())
            ->map(function (array $item) use ($allowed) {
                $item = array_intersect_key($item, array_flip($allowed));
                if (isset($item['image'])) {
                    $item['image'] = hcMediaUrl($item['image']);
                }

                return $item;
            })
            ->values()
            ->all();
    }
}
