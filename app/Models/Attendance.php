<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'meeting_number',
        'attendance_status_id',
        'attendance_date',
        'attendance_time',
        'lesson_material',
        'task_title',
        'task_description',
        'task_score',
        'study_plan_detail_id',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date:Y-m-d',
            'attendance_time' => 'datetime',
            'task_score' => 'integer',
        ];
    }

    public function study_plan_detail()
    {
        return $this->belongsTo(Study_plan_detail::class);
    }

    public function attendance_status()
        {
            return $this->belongsTo(Attendance_status::class);
        }

}
