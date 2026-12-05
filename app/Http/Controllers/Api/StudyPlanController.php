<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Study_plan;
use Illuminate\Http\Request;

class StudyPlanController extends Controller
{
    public function index()
        {
            $study_plan = Study_plan::with([
                'semester',
                'student',
                'study_plan_details.lecturer_course.course',
                'study_plan_details.lecturer_course.lecturer',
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
                'study_plan_details.lecturer_course.course',
                'study_plan_details.lecturer_course.lecturer',
            ]);
            return response()->json([
                'data' => $study_plan,
            ]);
        }

    public function store(Request $request)
        {
            $validated = $request->validate([
                'status' => ['boolean'],
                'student_id' => ['required', 'integer', 'exists:students,id'],
                'semester_id' => ['required', 'integer', 'exists:semesters,id'],
            ]);

            $study_plan = Study_plan::create($validated);
            $study_plan->load([
                'semester',
                'student',
                'study_plan_details.lecturer_course.course',
                'study_plan_details.lecturer_course.lecturer',
            ]);

            return response()->json([
                'message' => 'Study plan created successfully',
                'data' => $study_plan,
            ], 201);
        }

    public function update(Request $request, Study_plan $study_plan)
        {
            $validated = $request->validate([
                'status' => ['boolean'],
                'student_id' => ['required', 'integer', 'exists:students,id'],
                'semester_id' => ['required', 'integer', 'exists:semesters,id'],
            ]);
            $study_plan->update($validated);
            $study_plan->load([
                'semester',
                'student',
                'study_plan_details.lecturer_course.course',
                'study_plan_details.lecturer_course.lecturer',
            ]);

            return response()->json([
                'message' => 'Study plan updated successfully',
                'data' => $study_plan,
            ]);
        }


    public function destroy(Study_plan $study_plan)
        {
            $study_plan->delete();
            return response()->json([
                'message' => 'Study plan deleted successfully',
            ]);
        }
}
