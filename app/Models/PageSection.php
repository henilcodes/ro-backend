<?php

namespace App\Models;

use App\Enums\SectionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    use HasUuids;

    protected $fillable = [
        'page_id', 'key', 'type', 'eyebrow', 'title', 'highlight', 'subtitle', 'body', 'icon', 'image',
        'cta_label', 'cta_link', 'secondary_cta_label', 'secondary_cta_link', 'items', 'settings',
        'sort_order', 'status',
    ];

    protected $touches = ['page'];

    protected function casts(): array
    {
        return [
            'type' => SectionType::class,
            'items' => 'array',
            'settings' => 'array',
            'status' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // New sections go to the bottom of their page.
        static::creating(function (self $model) {
            if (blank($model->sort_order)) {
                $model->sort_order = (int) static::query()->where('page_id', $model->page_id)->max('sort_order') + 1;
            }
        });

        static::saving(function (self $model) {
            $model->key = hcGetSlug($model->key ?: $model->type?->value ?? 'section');
            // Strip fields this type does not use, so stale data never leaks to the API.
            $type = $model->type;
            if ($type) {
                foreach (['eyebrow', 'title', 'highlight', 'subtitle', 'body', 'image', 'icon'] as $field) {
                    if (! in_array($field, $type->fields(), true)) {
                        $model->{$field} = null;
                    }
                }
                if (! in_array('cta', $type->fields(), true)) {
                    $model->cta_label = $model->cta_link = null;
                }
                if (! in_array('secondary_cta', $type->fields(), true)) {
                    $model->secondary_cta_label = $model->secondary_cta_link = null;
                }
                if (! $type->hasItems()) {
                    $model->items = null;
                }
            }
        });

        static::saved(fn (self $s) => $s->page?->flushCache());
        static::deleted(fn (self $s) => $s->page?->flushCache());
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }
}
