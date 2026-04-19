<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource_Category extends Model
{
    protected $table = 'resource__categories';

    protected $fillable = [
        'name',
    ];

    public function resources()
    {
        return $this->hasMany(Resource::class,'resource__category_id', 'id');
    }
}
