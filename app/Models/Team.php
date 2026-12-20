<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'image',
        'email',
        'phone',
        'nmc_no',
        'qualifications',
        'position',
        'expertise',
        'facebook',
        'twitter',
        'linkedIn',
        'instagram',
        'description',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
