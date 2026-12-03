<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function study_program()
    {
        return $this->belongsTo(Study_program::class);
    }

    public function student_detail()
    {
        return $this->hasOne(Student_detail::class);
    }

    public function study_plan()
    {
        return $this->hasMany(Study_plan::class);
    }
}
