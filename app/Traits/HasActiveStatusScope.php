<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasActiveStatusScope
{
    protected static function bootHasActiveStatusScope()
    {
        static::addGlobalScope('ActiveStatusScope', function (Builder $builder) {
            $builder->where('status', true);
        });
    }
}
