<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'code',
        'customer_id',
        'status',
        'payment_status',
        'payment_method',
        'subtotal',
        'discount_total',
        'tax_total',
        'grand_total',
        'paid_total',
        'due_total',
        'ordered_at',
        'reminder_interval',
        'last_reminder_at',
        'notes',
    ];

    public function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'shipping_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'paid_total' => 'decimal:2',
            'due_total' => 'decimal:2',
            'ordered_at' => 'date',
            'last_reminder_at' => 'date',
            'reminder_interval' => 'integer'
        ];
    }

    public static function booted()
    {
        static::creating(function ($model) {
            $model->code ??= hcDateFormate(null, 'YmdHis');
        });
        static::deleting(function ($model) {
            $model->items()->delete();
            $model->reminderLogs()->delete();
            $model->addresses()->delete();
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reminderLogs(): HasMany
    {
        return $this->hasMany(OrderReminderLog::class);
    }

    public function addresses(): HasOne
    {
        return $this->hasOne(OrderAddress::class);
    }
}
