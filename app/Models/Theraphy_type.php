<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theraphy_type extends Model
{
    protected $fillable = [
        'name',
        'label'
    ];

    public function questionaries()
    {
        return $this->hasMany(Questionary::class,'theraphy_type_id','id');
    }
}
