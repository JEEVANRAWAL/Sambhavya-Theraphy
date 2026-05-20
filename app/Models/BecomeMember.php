<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BecomeMember extends Model
{
    protected $fillable = [
        'button_text',
        'button_link',
    ];
}
