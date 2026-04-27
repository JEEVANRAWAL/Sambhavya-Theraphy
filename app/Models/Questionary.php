<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questionary extends Model
{
    protected $fillable = [
        'label',
        'title',
        'sub',
        'type',
        'required',
        'options',
        'theraphy_type_id',
    ];

    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
    ];

    public function theraphyType()
    {
        return $this->belongsTo(Theraphy_type::class,'theraphy_type_id','id');
    }
}
