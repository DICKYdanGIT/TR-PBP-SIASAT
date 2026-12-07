<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Study_plan_detail;
use App\Models\Study_plan;
use App\Models\Lecturer_course;
use App\Services\AcademicProgress;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StudyPlanDetailController extends Controller
{
    public function index()
    {
        $study_plan = Study_plan_detail::with([
            'lecturer_course.course',
            'lecturer_course.lecturer',
            'study_plan.student',
            'study_plan.semester',
            'attendance.attendance_status',
        ])->latest()->get();

        return response()->json([
            'data' => $study_plan,
        ]);
    }

    public function show(Study_plan_detail $study_plan_detail)
    {
        $study_plan_detail->load([
            'lecturer_course.course',
            'lecturer_course.lecturer',
            'study_plan.student',
            'study_plan.semester',
            'attendance.attendance_status',
        ]);

        return response()->json([
            'data' => $study_plan_detail,
        ]);
    }

    public function store(Request $request, AcademicProgress $academicProgress)
    {
        $validated = $request->validate([
            'study_plan_id' => ['required', 'integer', 'exists:study_plans,id'],
            'lecturer_course_id' => ['required', 'integer', 'exists:lecturer_courses,id'],
        ]);

        $study_plan = Study_plan::findOrFail($validated['study_plan_id']);
        $lecturer_course = Lecturer_course::findOrFail($validated['lecturer_course_id']);

        if ($study_plan->semester_id != $lecturer_course->semester_id) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Jadwal kuliah tidak sesuai dengan semester KST.',
            ]);
        }

        if (!$lecturer_course->status) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Jadwal kuliah tidak aktif.',
            ]);
        }
        if (!$lecturer_course->course?->status) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Mata kuliah tidak aktif.',
            ]);
        }

        $this->ensureCreditLimit($study_plan, $lecturer_course, $academicProgress);

        $exists = Study_plan_detail::where('study_plan_id', $study_plan->id)
            ->where('lecturer_course_id', $lecturer_course->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Mata kuliah sudah diambil dalam KST.',
            ]);
        }

        $study_plan_detail = Study_plan_detail::create($validated);

        $study_plan_detail->load([
            'lecturer_course.course',
            'lecturer_course.lecturer',
            'study_plan.student',
            'study_plan.semester',
            'attendance.attendance_status',
        ]);

        return response()->json([
            'message' => 'Study plan created successfully',
            'data' => $study_plan_detail,
        ], 201);
    }

    public function update(Request $request, Study_plan_detail $study_plan_detail, AcademicProgress $academicProgress)
    {
        $validated = $request->validate([
            'study_plan_id' => ['sometimes', 'integer', 'exists:study_plans,id'],
            'lecturer_course_id' => ['sometimes', 'integer', 'exists:lecturer_courses,id'],
        ]);

        $study_plan_id = $validated['study_plan_id'] ?? $study_plan_detail->study_plan_id;
        $lecturer_course_id = $validated['lecturer_course_id'] ?? $study_plan_detail->lecturer_course_id;

        $study_plan = Study_plan::findOrFail($study_plan_id);
        $lecturer_course = Lecturer_course::findOrFail($lecturer_course_id);

        if ($study_plan->semester_id != $lecturer_course->semester_id) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Jadwal kuliah tidak sesuai dengan semester KST.',
            ]);
        }

        if (!$lecturer_course->status) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Jadwal kuliah tidak aktif.',
            ]);
        }
        if (!$lecturer_course->course?->status) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Mata kuliah tidak aktif.',
            ]);
        }

        $this->ensureCreditLimit($study_plan, $lecturer_course, $academicProgress, $study_plan_detail);

        $exists = Study_plan_detail::where('study_plan_id', $study_plan_id)
            ->where('lecturer_course_id', $lecturer_course_id)
            ->where('id', '!=', $study_plan_detail->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => 'Mata kuliah sudah diambil dalam KST.',
            ]);
        }

        $previousStudent = $study_plan_detail->study_plan?->student;
        $study_plan_detail->update($validated);
        $newStudent = $study_plan_detail->unsetRelation('study_plan')
            ->load('study_plan.student')
            ->study_plan?->student;

        if ($previousStudent && $newStudent && $previousStudent->id !== $newStudent->id) {
            $academicProgress->refreshCumulativeGpa($previousStudent);
            $academicProgress->refreshCumulativeGpa($newStudent);
        }

        $study_plan_detail->load([
            'lecturer_course.course',
            'lecturer_course.lecturer',
            'study_plan.student',
            'study_plan.semester',
            'attendance.attendance_status',
        ]);

        return response()->json([
            'message' => 'Study plan updated successfully',
            'data' => $study_plan_detail,
        ]);
    }

    public function destroy(Study_plan_detail $study_plan_detail)
    {
        $student = $study_plan_detail->study_plan?->student;
        $study_plan_detail->attendance()->delete();
        $study_plan_detail->delete();

        if ($student) {
            app(AcademicProgress::class)->refreshCumulativeGpa($student);
        }

        return response()->json([
            'message' => 'Study plan detail deleted successfully',
        ]);
    }

    private function ensureCreditLimit(
        Study_plan $studyPlan,
        Lecturer_course $lecturerCourse,
        AcademicProgress $academicProgress,
        ?Study_plan_detail $currentDetail = null,
    ): void {
        $creditsAlreadySelected = $studyPlan->study_plan_detail()
            ->where('id', '!=', $currentDetail?->id ?? 0)
            ->with('lecturer_course.course')
            ->get()
            ->sum(fn (Study_plan_detail $detail) => $detail->lecturer_course?->course?->credit_units ?? 0);

        $creditsAfterChange = $creditsAlreadySelected + ($lecturerCourse->course?->credit_units ?? 0);
        $maximumCredits = $academicProgress->maximumCredits(
            $studyPlan->student()->firstOrFail(),
            $studyPlan->semester()->firstOrFail(),
        );

        if ($creditsAfterChange > $maximumCredits) {
            throw ValidationException::withMessages([
                'lecturer_course_id' => "Beban KST melebihi batas {$maximumCredits} SKS berdasarkan IPS semester sebelumnya dan IPK.",
            ]);
        }
    }
}
