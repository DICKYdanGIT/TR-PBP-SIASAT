<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study_program extends Model
{
    public function student()
    {
        return $this->hasMany(Student::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function course()
    {
        return $this->hasMany(Course::class);
    }
}
