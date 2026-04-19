<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $table = 'resources';

    public function category()
    {
        return $this->belongsTo(Resource_Category::class, 'resource__category_id');
    }
}
