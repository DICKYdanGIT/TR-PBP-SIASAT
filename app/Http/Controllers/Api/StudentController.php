<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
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
                'batch_of' => ['nullable', 'integer'],
                'current_semester' => ['nullable', 'integer'],
                'total_credits' => ['nullable', 'integer'],
                'email' => ['nullable', 'email', 'unique:students,email'],
                'cummulative_gpa' => ['nullable', 'numeric', 'between:0,4'],
                'is_active' => ['boolean'],
                'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id']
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
