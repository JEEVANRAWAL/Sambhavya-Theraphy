<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $table = 'resources';

    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'resource__category_id',
        'type',
        'extra',
        'slug',
    ];

    protected $casts = [
        'extra' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Resource_Category::class, 'resource__category_id');
    }
}
