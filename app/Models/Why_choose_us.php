<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Why_choose_us extends Model
{
    protected $table = 'why_choose_uses';

    protected $fillable = [
        'heading',
        'description',
        'image',
        'content',
    ];

    protected $casts = [
        'content' => 'array'
    ];
}
