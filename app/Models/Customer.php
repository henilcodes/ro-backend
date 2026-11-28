<?php

namespace App\Models;

use App\Models\World\City;
use App\Traits\HasActiveStatusScope;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes, HasUuids, HasActiveStatusScope;

    public $fillable = [
        'name',
        'email',
        'phone',
        'secondary_phone',
        'gender',
        'notes',
        'birthday',
        'preferences',
        'status',
    ];

    public function casts(): array
    {
        return [
            'status' => 'boolean',
            'birthday' => 'date',
            'preferences' => 'array',
        ];
    }

    public static function booted()
    {
        static::saving(function ($model) {
            $model->secondary_phone ??= $model->phone;
        });
        static::deleting(function ($model) {
            $model->orders()->delete();
            $model->addresses()->delete();
        });
    }

    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
