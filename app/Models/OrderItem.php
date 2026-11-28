<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItem extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'order_id',
        'product_id',
        'name',
        'sku',
        'cost_price',
        'selling_price',
        'quantity',
        'discount_total',
        'tax_rate',
        'subtotal',
        'snapshot',
    ];

    public function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'quantity' => 'integer',
            'discount_total' => 'decimal:2',
            'tax_rate' => 'integer',
            'subtotal' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function category(): MorphTo
    {
        return $this->belongsTo;
    }
}
