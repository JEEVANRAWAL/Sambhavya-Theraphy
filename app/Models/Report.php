<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'reports';

    protected $fillable = [
        'title',
        'publication_id',
        'thumbnail',
        'file',
        'description',
        'slug',
    ];

    public function publication()
    {
        return $this->belongsTo(Publication::class, 'publication_id');
    }
}
