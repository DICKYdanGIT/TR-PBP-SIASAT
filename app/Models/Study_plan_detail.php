<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\AcademicProgress;

class Study_plan_detail extends Model
{
    protected $fillable = [
        'total_score',
        'grade_letter',
        'is_passed',
        'study_plan_id',
        'lecturer_course_id',
    ];

    protected function casts(): array
    {
        return [
            'total_score' => 'integer',
            'is_passed' => 'boolean',
        ];
    }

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

            $this->refreshStudentGpa();

            return;
        }

        $average = (int) floor($scores->avg());
        $grade = AcademicProgress::gradeForScore($average);

        $this->update([
            'total_score' => $average,
            'grade_letter' => $grade,
            'is_passed' => in_array($grade, ['A', 'AB', 'B', 'BC', 'C'], true),
        ]);

        $this->refreshStudentGpa();
    }

    private function refreshStudentGpa(): void
    {
        $student = $this->study_plan?->student;

        if ($student) {
            app(AcademicProgress::class)->refreshCumulativeGpa($student);
        }
    }
}
