<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function dashboard(Request $request)
    {
        $student = $request->user()->student()
            ->with([
                'study_program',
                'study_plan.semester',
                'study_plan.study_plan_detail.lecturer_course.course',
                'study_plan.study_plan_detail.lecturer_course.lecturer',
                'study_plan.study_plan_detail.attendance.attendance_status',
            ])
            ->first();

        if (! $student) {
            return response()->json([
                'message' => 'Profil mahasiswa untuk akun ini tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'data' => [
                'student' => $student,
                'study_plans' => $student->study_plan,
            ],
        ]);
    }

    public function index()
    {
        $student = Student::with('study_program')
            ->latest()->get();

        return response()->json([
            'data' => $student,
        ]);
    }

    public function show(Student $student)
    {
        $student->load('study_program');

        return response()->json([
            'data' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'batch_of' => ['nullable', 'integer', 'between:1900,'.(now()->year + 1)],
            'current_semester' => ['nullable', 'integer', 'between:1,14'],
            'total_credits' => ['nullable', 'integer', 'between:0,150'],
            'email' => ['nullable', 'email', Rule::unique('students', 'email')->ignore($student->id)],
            'is_active' => ['boolean'],
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
        ]);

        $student->update($validated);
        $student->load('study_program:id,program_code,program_name');

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $student,
        ]);
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully',
        ]);
    }
}
