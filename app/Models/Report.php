<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'reports';

    public function publication()
    {
        return $this->belongsTo(Publication::class, 'publication_id');
    }
}
