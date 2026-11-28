<?php

namespace App\Models;

use App\Enums\PageTemplate;
use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    use SoftDeletes, HasUuids, HasSortOrder;

    protected $fillable = [
        'title', 'slug', 'template', 'body', 'meta_title', 'meta_description', 'og_image',
        'show_in_header', 'show_in_footer', 'sort_order', 'status',
    ];

    protected function casts(): array
    {
        return [
            'template' => PageTemplate::class,
            'show_in_header' => 'boolean',
            'show_in_footer' => 'boolean',
            'status' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->slug = filled($model->slug) ? hcGetSlug($model->slug) : hcGetSlug($model->title);
        });

        static::saved(fn (self $page) => $page->flushCache());
        static::deleted(fn (self $page) => $page->flushCache());
    }

    public static function cacheKey(string $slug): string
    {
        return "page:{$slug}";
    }

    public function flushCache(): void
    {
        Cache::forget(static::cacheKey($this->slug));
        Cache::forget(static::cacheKey($this->getOriginal('slug') ?? $this->slug));
        Cache::forget('pages:navigation');
    }

    public function path(): string
    {
        return $this->template->path($this->slug);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function activeSections(): HasMany
    {
        return $this->sections()->where('status', true);
    }
}
