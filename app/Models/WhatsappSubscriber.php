<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappSubscriber extends Model
{
    protected $fillable = [
        'phone_number',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
