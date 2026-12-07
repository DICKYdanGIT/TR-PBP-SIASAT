<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lecturer_course;
use Illuminate\Http\Request;

class LecturerCourseController extends Controller
{
    public function index()
        {
            $lecturer_courses = Lecturer_course::with('course', 'lecturer', 'semester')
                ->latest()->get();

            return response()->json([
                'data' => $lecturer_courses,
            ]);
        }

    public function show(Lecturer_course $lecturer_course)
        {
            $lecturer_course->load('course', 'lecturer', 'semester');

            return response()->json([
                'data' => $lecturer_course,
            ]);
        }

    public function store(Request $request)
        {
            $validated = $request->validate([
                'lecturer_id' => ['required', 'integer', 'exists:lecturers,id'],
                'course_id' => ['required', 'integer', 'exists:courses,id'],
                'day' => ['required', 'integer', 'between:1,7'],
                'time_start' => ['required', 'date_format:H:i,H:i:s'],
                'time_end' => ['required', 'date_format:H:i,H:i:s', 'after:time_start'],
                'room' => ['required', 'string', 'max:255'],
                'status' => ['required', 'boolean'],
                'semester_id' => ['required', 'integer', 'exists:semesters,id'],
            ]);

            $lecturer_course = Lecturer_course::create($validated);

            $lecturer_course->load('course', 'lecturer', 'semester');

            return response()->json([
                'message' => 'Lecturer course created successfully',
                'data' => $lecturer_course,
            ], 201);
        }

    public function update(Request $request, Lecturer_course $lecturer_course)
        {
            $validated = $request->validate([
                'lecturer_id' => ['required', 'integer', 'exists:lecturers,id'],
                'course_id' => ['required', 'integer', 'exists:courses,id'],
                'day' => ['required', 'integer', 'between:1,7'],
                'time_start' => ['required', 'date_format:H:i,H:i:s'],
                'time_end' => ['required', 'date_format:H:i,H:i:s', 'after:time_start'],
                'room' => ['required', 'string', 'max:255'],
                'status' => ['required', 'boolean'],
                'semester_id' => ['required', 'integer', 'exists:semesters,id'],
            ]);

            $lecturer_course->update($validated);

            $lecturer_course->load('course', 'lecturer');

            return response()->json([
                'message' => 'Lecturer course updated successfully',
                'data' => $lecturer_course,
            ]);
        }


    public function destroy(Lecturer_course $lecturer_course)
        {
            $lecturer_course->delete();

            return response()->json([
                'message' => 'Lecturer course deleted successfully',
            ]);
        }
}
