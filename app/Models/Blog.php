<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'tag_id',
        'slug',
    ];

   public function tag()
   {
    return $this->belongsTo(Tag::class);
   }
}
