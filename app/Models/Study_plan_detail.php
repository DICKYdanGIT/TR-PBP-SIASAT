<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study_plan_detail extends Model
{
    public function course_detail()
    {
        return $this->belongsTo(Course_detail::class);
    }

    public function study_plan()
    {
        return $this->belongsTo(Study_plan::class);
    }

    public function grade()
    {
        return $this->hasOne(Grade::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }
}
