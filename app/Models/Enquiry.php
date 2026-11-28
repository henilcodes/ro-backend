<?php

namespace App\Models;

use App\Enums\EnquiryStatus;
use App\Enums\EnquiryType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Enquiry extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'reference', 'type', 'status', 'name', 'email', 'phone', 'subject', 'message', 'service_id',
        'product_id', 'address', 'city', 'pincode', 'preferred_date', 'time_slot', 'source_url',
        'ip_address', 'user_agent', 'admin_notes', 'contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => EnquiryType::class,
            'status' => EnquiryStatus::class,
            'preferred_date' => 'date',
            'contacted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            $model->status ??= EnquiryStatus::NEW;
            $model->reference ??= static::generateReference($model->type);
        });

        static::updating(function (self $model) {
            if ($model->isDirty('status') && $model->status !== EnquiryStatus::NEW && ! $model->contacted_at) {
                $model->contacted_at = now();
            }
        });
    }

    public static function generateReference(?EnquiryType $type): string
    {
        $prefix = $type === EnquiryType::SERVICE_BOOKING ? 'SB' : 'EQ';

        do {
            $reference = $prefix . now()->format('ymd') . strtoupper(Str::random(4));
        } while (static::withTrashed()->where('reference', $reference)->exists());

        return $reference;
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', EnquiryStatus::open());
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (! $digits) {
            return null;
        }
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode("Hello {$this->name}, this is " . hcSetting('site_name') . " regarding your request {$this->reference}.");
    }
}
