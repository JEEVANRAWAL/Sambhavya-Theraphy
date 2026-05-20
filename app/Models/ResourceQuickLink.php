<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceQuickLink extends Model
{
    protected $fillable = [
        'title',
        'url'
    ];
}
