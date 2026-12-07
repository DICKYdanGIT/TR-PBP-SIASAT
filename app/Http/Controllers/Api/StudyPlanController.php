<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Study_plan;
use App\Models\Student;
use App\Models\Semester;
use App\Services\AcademicProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudyPlanController extends Controller
{
    public function index()
    {
        $study_plan = Study_plan::with([
            'semester',
            'student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
        ])
            ->latest()
            ->get();

        return response()->json([
            'data' => $study_plan,
        ]);
    }

    public function show(Study_plan $study_plan)
    {
        $study_plan->load([
            'semester',
            'student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
        ]);

        return response()->json([
            'data' => $study_plan,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'status' => ['boolean'],
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
                Rule::unique('study_plans', 'student_id')
                    ->where(fn ($query) => $query->where('semester_id', $request->input('semester_id'))),
            ],
            'semester_id' => ['required', 'integer', 'exists:semesters,id'],
        ]);

        $study_plan = Study_plan::create($validated);
        $study_plan->load([
            'semester',
            'student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
        ]);

        return response()->json([
            'message' => 'Study plan created successfully',
            'data' => $study_plan,
        ], 201);
    }

    public function update(Request $request, Study_plan $study_plan, AcademicProgress $academicProgress)
    {
        $validated = $request->validate([
            'status' => ['boolean'],
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
                Rule::unique('study_plans', 'student_id')
                    ->where(fn ($query) => $query->where('semester_id', $request->input('semester_id')))
                    ->ignore($study_plan->id),
            ],
            'semester_id' => ['required', 'integer', 'exists:semesters,id'],
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $semester = Semester::findOrFail($validated['semester_id']);
        $credits = $study_plan->study_plan_detail()
            ->with('lecturer_course.course')
            ->get()
            ->sum(fn ($detail) => $detail->lecturer_course?->course?->credit_units ?? 0);
        $maximumCredits = $academicProgress->maximumCredits($student, $semester);

        if ($credits > $maximumCredits) {
            throw ValidationException::withMessages([
                'semester_id' => "Mata kuliah pada KST ini melebihi batas {$maximumCredits} SKS untuk semester yang dipilih.",
            ]);
        }

        $previousStudent = $study_plan->student;
        $study_plan->update($validated);

        if ($previousStudent && $previousStudent->id !== $student->id) {
            $academicProgress->refreshCumulativeGpa($previousStudent);
            $academicProgress->refreshCumulativeGpa($student);
        }

        $study_plan->load([
            'semester',
            'student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
        ]);

        return response()->json([
            'message' => 'Study plan updated successfully',
            'data' => $study_plan,
        ]);
    }

    public function destroy(Study_plan $study_plan, AcademicProgress $academicProgress)
    {
        $student = $study_plan->student;

        DB::transaction(function () use ($study_plan): void {
            foreach ($study_plan->study_plan_detail as $detail) {
                $detail->attendance()->delete();
                $detail->delete();
            }

            $study_plan->delete();
        });

        if ($student) {
            $academicProgress->refreshCumulativeGpa($student);
        }

        return response()->json([
            'message' => 'Study plan deleted successfully',
        ]);
    }
}
