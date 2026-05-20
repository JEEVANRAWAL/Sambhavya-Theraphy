<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'about_heading',
        'about_content',
        'thumbnail',
        'our_mission',
        'our_vision',
        'longdescription',
    ];
}
