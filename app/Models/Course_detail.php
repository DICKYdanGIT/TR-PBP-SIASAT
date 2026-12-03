<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course_detail extends Model
{
    public function lecturer_course()
    {
        return $this->belongsTo(Lecturer_course::class);
    }

    public function study_plan_detail()
    {
        return $this->hasMany(Study_plan_detail::class);
    }
}
