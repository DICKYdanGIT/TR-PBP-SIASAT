<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer_course extends Model
{
    protected $fillable = [
        'lecturer_id',
        'course_id',
        'day',
        'time_start',
        'time_end',
        'room',
        'status',
        'semester_id'
    ];

    protected function casts(): array
    {
        return [
            'day' => 'integer',
            'status' => 'boolean',
        ];
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function study_plan_detail()
    {
        return $this->hasMany(Study_plan_detail::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}
