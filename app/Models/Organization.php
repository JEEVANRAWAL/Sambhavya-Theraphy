<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
     protected $fillable = [
        'name',
        'address',
        'phone',
        'alt_phone',
        'whatsapp_phone',
        'email',
        'facebook',
        'linkedIn',
        'twitter',
        'instagram',
        'extra',
    ];

    protected $casts = [
        'extra' => 'array',
    ];
}
