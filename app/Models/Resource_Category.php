<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource_Category extends Model
{
    protected $table = 'resource_categories';

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }
}
