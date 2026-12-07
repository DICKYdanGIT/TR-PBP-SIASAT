<?php

namespace App\Services;

use App\Models\Semester;
use App\Models\Student;
use App\Models\Study_plan;

class AcademicProgress
{
    private const DIAGONAL_CREDITS = [
        0 => 8, 1 => 8, 2 => 8, 3 => 8, 4 => 8,
        5 => 8, 6 => 8, 7 => 8, 8 => 8, 9 => 8,
        10 => 8, 11 => 8, 12 => 8, 13 => 8, 14 => 9,
        15 => 9, 16 => 10, 17 => 10, 18 => 11, 19 => 11,
        20 => 12, 21 => 13, 22 => 14, 23 => 14, 24 => 14,
        25 => 15, 26 => 15, 27 => 15, 28 => 15, 29 => 15,
        30 => 16, 31 => 16, 32 => 16, 33 => 16, 34 => 16,
        35 => 17, 36 => 17, 37 => 18, 38 => 18, 39 => 18,
        40 => 18,
    ];

    public static function gradeForScore(float $score): string
    {
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'AB',
            $score >= 70 => 'B',
            $score >= 65 => 'BC',
            $score >= 60 => 'C',
            $score >= 55 => 'CD',
            $score >= 50 => 'D',
            default => 'E',
        };
    }

    public static function gradePoints(?string $grade): ?float
    {
        return match ($grade) {
            'A' => 4.0,
            'AB' => 3.5,
            'B' => 3.0,
            'BC' => 2.5,
            'C' => 2.0,
            'CD' => 1.5,
            'D' => 1.0,
            'E' => 0.0,
            default => null,
        };
    }

    public function maximumCredits(Student $student, Semester $semester): int
    {
        $previousPlan = $this->previousStudyPlan($student, $semester);

        if (! $previousPlan) {
            return 14;
        }

        $ips = $this->semesterIndex($previousPlan);
        $gpa = $this->cumulativeIndex($student);

        if ($ips === null || $gpa === null) {
            return 8;
        }

        $lowerIndex = min($ips, $gpa);
        $higherIndex = max($ips, $gpa);
        $lowerTenths = max(0, min(40, (int) floor($lowerIndex * 10 + 0.000001)));
        $higherTenths = max(0, min(40, (int) floor($higherIndex * 10 + 0.000001)));
        $diagonalCredits = self::DIAGONAL_CREDITS[$lowerTenths];
        // Use the lower matrix diagonal, then add 0.4 SKS per 0.1 index difference.
        $differenceBonus = intdiv(($higherTenths - $lowerTenths) * 4, 10);

        return min(20, $diagonalCredits + $differenceBonus);
    }

    public function refreshCumulativeGpa(Student $student): void
    {
        $weightedPoints = 0.0;
        $gradedCredits = 0;
        $plans = $student->study_plan()
            ->with('study_plan_detail.lecturer_course.course')
            ->get();

        foreach ($plans as $plan) {
            foreach ($plan->study_plan_detail as $detail) {
                $points = self::gradePoints($detail->grade_letter);
                $credits = $detail->lecturer_course?->course?->credit_units;

                if ($points === null || ! $credits) {
                    continue;
                }

                $weightedPoints += $points * $credits;
                $gradedCredits += $credits;
            }
        }

        $student->forceFill([
            'cummulative_gpa' => $gradedCredits > 0
                ? floor(($weightedPoints / $gradedCredits) * 100) / 100
                : null,
        ])->save();
    }

    private function previousStudyPlan(Student $student, Semester $semester): ?Study_plan
    {
        $currentKey = $this->semesterKey($semester);

        return $student->study_plan()
            ->with([
                'semester',
                'study_plan_detail.lecturer_course.course',
            ])
            ->get()
            ->filter(fn (Study_plan $plan) => $this->semesterKey($plan->semester) < $currentKey)
            ->sortBy(fn (Study_plan $plan) => $this->semesterKey($plan->semester))
            ->last();
    }

    private function semesterIndex(Study_plan $plan): ?float
    {
        $weightedPoints = 0.0;
        $gradedCredits = 0;

        foreach ($plan->study_plan_detail as $detail) {
            $points = self::gradePoints($detail->grade_letter);
            $credits = $detail->lecturer_course?->course?->credit_units;

            if ($points === null || ! $credits) {
                continue;
            }

            $weightedPoints += $points * $credits;
            $gradedCredits += $credits;
        }

        return $gradedCredits > 0
            ? floor(($weightedPoints / $gradedCredits) * 100) / 100
            : null;
    }

    private function cumulativeIndex(Student $student): ?float
    {
        if ($student->cummulative_gpa !== null) {
            return (float) $student->cummulative_gpa;
        }

        $this->refreshCumulativeGpa($student->loadMissing('study_plan'));
        $gpa = $student->fresh()->cummulative_gpa;

        return $gpa === null ? null : (float) $gpa;
    }

    private function semesterKey(?Semester $semester): int
    {
        if (! $semester) {
            return 0;
        }

        $term = $semester->semester_name === 'Genap' ? 2 : 1;

        return ((int) $semester->academic_year * 2) + $term;
    }
}
