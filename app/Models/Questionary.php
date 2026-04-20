<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questionary extends Model
{
    protected $fillable = [
        'label',
        'title',
        'sub',
        'type',
        'required',
        'options',
    ];

    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
    ];
}
