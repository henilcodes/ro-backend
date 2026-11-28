<?php

namespace App\Models;

use App\Enums\CatalogType;
use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes, HasUuids, HasSortOrder;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'cost_price',
        'selling_price',
        'mrp',
        'images',
        'status',
        'unit',
        'unit_value',
        'capacity',
        'technologies',
        'features',
        'specifications',
        'warranty',
        'installation_included',
        'in_stock',
        'rating',
        'review_count',
        'is_featured',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    public static function booted()
    {
        static::saving(function ($model) {
            $model->sku ??= hcDateFormate(null, 'YmdHis');
            $model->slug = filled($model->slug) ? hcGetSlug($model->slug) : hcGetSlug($model->name);
            $model->unit ??= 'pcs';
            $model->unit_value ??= 1;
        });
    }

    public function casts(): array
    {
        return [
            'status' => 'boolean',
            'images' => 'array',
            'technologies' => 'array',
            'features' => 'array',
            'specifications' => 'array',
            'installation_included' => 'boolean',
            'in_stock' => 'boolean',
            'is_featured' => 'boolean',
            'selling_price' => 'decimal:2',
            'mrp' => 'decimal:2',
            'rating' => 'decimal:1',
            'review_count' => 'integer',
        ];
    }

    /** Percentage saved versus MRP, or 0 when no MRP is set. */
    protected function discountPercent(): Attribute
    {
        return Attribute::get(function (): int {
            $mrp = (float) $this->mrp;
            $price = (float) $this->selling_price;

            return $mrp > 0 && $price > 0 && $mrp > $price ? (int) round((($mrp - $price) / $mrp) * 100) : 0;
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function catalogs(): HasMany
    {
        return $this->hasMany(Catalog::class);
    }

    public function brochure(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Catalog::class)
            ->where('status', true)
            ->orderByRaw('type = ? desc', [CatalogType::BROCHURE->value])
            ->orderBy('sort_order');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }
}
