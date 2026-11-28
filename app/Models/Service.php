<?php

namespace App\Models;

use App\Enums\IconOption;
use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes, HasUuids, HasSortOrder;

    protected $fillable = [
        'name', 'slug', 'short_description', 'description', 'icon', 'image', 'price_label',
        'duration', 'features', 'is_featured', 'is_bookable', 'sort_order', 'status',
    ];

    protected function casts(): array
    {
        return [
            'icon' => IconOption::class,
            'features' => 'array',
            'is_featured' => 'boolean',
            'is_bookable' => 'boolean',
            'status' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->slug = filled($model->slug) ? hcGetSlug($model->slug) : hcGetSlug($model->name);
        });
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }
}
