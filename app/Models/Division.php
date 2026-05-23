<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'is_active',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function jobTitles()
    {
        return $this->hasMany(JobTitle::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}