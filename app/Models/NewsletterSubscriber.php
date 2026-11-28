<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = ['email', 'status', 'ip_address', 'unsubscribed_at'];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'unsubscribed_at' => 'datetime',
        ];
    }
}
