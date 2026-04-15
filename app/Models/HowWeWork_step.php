<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HowWeWork_step extends Model
{
    protected $table = 'how_we_work_steps';

    protected $fillable = [
        'step_title',
        'step_description',
        'order'
    ];
}
