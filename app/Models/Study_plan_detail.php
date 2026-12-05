<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study_plan_detail extends Model
{
    protected $fillable = [
        'total_score',
        'grade_letter',
        'is_passed',
        'study_plan_id',
        'lecturer_course_id',
    ];

    public function lecturer_course()
    {
        return $this->belongsTo(Lecturer_course::class);
    }

    public function study_plan()
    {
        return $this->belongsTo(Study_plan::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function calculateGrade()
    {
        $scores = $this->attendance()
            ->whereNotNull('task_score')
            ->pluck('task_score');

        if ($scores->isEmpty()) {
            $this->update([
                'total_score' => null,
                'grade_letter' => null,
                'is_passed' => false,
            ]);

            return;
        }

        $average = round($scores->avg(), 2);

        if ($average > 90) {
            $grade = 'A';
        } elseif ($average >= 80) {
            $grade = 'B';
        } elseif ($average >= 70) {
            $grade = 'C';
        } elseif ($average >= 60) {
            $grade = 'D';
        } else {
            $grade = 'E';
        }

        $this->update([
            'total_score' => $average,
            'grade_letter' => $grade,
            'is_passed' => in_array($grade, ['A', 'B', 'C']),
        ]);
    }
}
