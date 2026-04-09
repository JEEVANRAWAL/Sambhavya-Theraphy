<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    protected $table = 'publications';

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
