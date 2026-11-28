<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasSortOrder
{
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy($this->qualifyColumn('sort_order'))->orderBy($this->qualifyColumn('created_at'));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), true);
    }

    protected static function bootHasSortOrder(): void
    {
        static::creating(function ($model) {
            if (blank($model->sort_order)) {
                $model->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });
    }
}
