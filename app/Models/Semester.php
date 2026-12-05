<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = [
        'semester_name',
        'academic_year',
        'is_active'
    ];
    public function study_plan()
    {
        return $this->hasMany(Study_plan::class);
    }
    public function lecturer_course()
    {
        return $this->hasMany(Lecturer_course::class);
    }
}
