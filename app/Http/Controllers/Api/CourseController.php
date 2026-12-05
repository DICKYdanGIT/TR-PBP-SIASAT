<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('study_program')
            ->latest()->get();

        return response()->json([
            'data' => $courses,
        ]);
    }

    public function show(Course $course)
        {
            $course->load('study_program');

            return response()->json([
                'data' => $course,
            ]);
        }

    public function store(Request $request)
        {
            $validated = $request->validate([
                'course_code' => ['required', 'string', 'max:10', 'unique:courses,course_code'],
                'course_name' => ['required', 'string', 'max:255', 'unique:courses,course_name'],
                'credit_units' => ['required', 'integer'],
                'status' => ['required', 'boolean'],
                'study_program_id' => ['required', 'exists:study_programs,id'],
            ]);

            $course = Course::create($validated);

            $course->load('study_program:id,program_code,program_name');

            return response()->json([
                'message' => 'Course created successfully',
                'course' => $course,
            ], 201);
        }

    public function update(Request $request, Course $course)
        {
            $validated = $request->validate([
                'course_code' => ['required', 'string', 'max:10', 'unique:courses,course_code'],
                'course_name' => ['required', 'string', 'max:255', 'unique:courses,course_name'],
                'credit_units' => ['required', 'integer'],
                'status' => ['required', 'boolean'],
                'study_program_id' => ['required', 'exists:study_programs,id'],
            ]);


            $course->update($validated);

            $course->load('study_program:id,program_code,program_name');

            return response()->json([
                'message' => 'Course updated successfully',
                'data' => $course,
            ]);
        }

    public function destroy(Course $course)
        {
            $course->delete();

            return response()->json([
                'message' => 'Course deleted successfully',
            ]);
        }
}
