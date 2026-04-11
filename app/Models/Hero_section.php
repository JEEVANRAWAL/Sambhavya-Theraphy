<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hero_section extends Model
{
    protected $fillable = [
        'hero_eyebrow',
        'hero_heading',
        'highlighted_doctor'
    ];

    protected $casts = [
        'highlighted_doctor' => 'array',
    ];
}
