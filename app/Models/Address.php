<?php

namespace App\Models;

use App\Models\World\City;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes;

    // protected $hidden = ['pivot'];

    protected $fillable = [
        'title',
        'receiver_name',
        'receiver_phone',
        'postal_code',
        'street',
        'city_id',
        'remark',
    ];
    
    public function addressable(){
        return $this->morphTo();
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
