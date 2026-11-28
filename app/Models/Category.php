<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes, HasUuids, HasSortOrder;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'status',
        'description',
        'sort_order',
    ];

    public function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public static function booted()
    {
        static::saving(function ($model) {
            $model->slug = filled($model->slug) ? hcGetSlug($model->slug) : hcGetSlug($model->name);
        });
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withTimestamps();
    }
}
