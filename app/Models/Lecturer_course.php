<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer_course extends Model
{
    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function course_detail()
    {
        return $this->hasMany(Course_detail::class);
    }
}
