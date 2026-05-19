<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSectionInfo extends Model
{
    protected $fillable = [
        'section_name',
        'title',
        'sub_title',
        'description',
        'button_text',
    ];
}
