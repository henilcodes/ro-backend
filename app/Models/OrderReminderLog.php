<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReminderLog extends Model
{
    use HasUuids;

    protected $fillable = [
        'order_id',
        'channels',
        'status',
        'sent_at',
    ];

    public function casts(): array
    {
        return [
            'channels' => 'array',
            'status' => 'boolean',
            'sent_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
