<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = [
        'image',
        'text',
        'link',
        'type',
        'status',
        'extra'
    ];

    protected $casts = [
        'extra' => 'array',
        'status' => 'boolean',
    ];
}
