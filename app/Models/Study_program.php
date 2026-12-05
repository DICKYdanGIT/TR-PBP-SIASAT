<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study_program extends Model
{
    protected $fillable = [
        'program_code',
        'program_name',
        'faculty_id',
    ];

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

    // public function nim_sequence()
    // {
    //     return $this->hasMany(Nim_sequence::class);
    // }

}
