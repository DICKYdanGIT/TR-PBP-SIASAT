<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendance = Attendance::with([
            'study_plan_detail',
            'attendance_status',
        ])->latest()->get();

        return response()->json([
            'message' => 'Data attendance berhasil ditampilkan',
            'data' => $attendance,
        ]);
    }

    public function show(Attendance $attendance)
    {
        $attendance->load([
            'study_plan_detail',
            'attendance_status',
        ]);

        return response()->json([
            'data' => $attendance,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'meeting_number' => ['required', 'integer', 'min:1'],
            'attendance_status_id' => ['required', 'exists:attendances_status,id'],
            'attendance_date' => ['required', 'date'],
            'attendance_time' => ['required', 'date_format:H:i'],
            'lesson_material' => ['nullable', 'string'],
            'task_title' => ['nullable', 'string', 'max:255'],
            'task_description' => ['nullable', 'string'],
            'task_score' => ['nullable', 'numeric', 'between:0,100'],
            'study_plan_detail_id' => ['required', 'exists:study_plan_details,id'],
        ]);

        $attendance = Attendance::create($validated);

        $attendance->study_plan_detail->calculateGrade();

        $attendance->load([
            'study_plan_detail',
            'attendance_status',
        ]);

        return response()->json([
            'message' => 'Attendance created successfully',
            'data' => $attendance,
        ], 201);
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'meeting_number' => ['required', 'integer', 'min:1'],
            'attendance_status_id' => ['required', 'exists:attendances_status,id'],
            'attendance_date' => ['required', 'date'],
            'attendance_time' => ['required', 'date_format:H:i'],
            'lesson_material' => ['nullable', 'string'],
            'task_title' => ['nullable', 'string', 'max:255'],
            'task_description' => ['nullable', 'string'],
            'task_score' => ['nullable', 'numeric', 'between:0,100'],
            'study_plan_detail_id' => ['required', 'exists:study_plan_details,id'],
        ]);

        $attendance->update($validated);

        $attendance->study_plan_detail->calculateGrade();

        $attendance->load([
            'study_plan_detail',
            'attendance_status',
        ]);

        return response()->json([
            'message' => 'Attendance updated successfully',
            'data' => $attendance,
        ]);
    }

    public function destroy(Attendance $attendance)
    {
        $study_plan_detail = $attendance->study_plan_detail;

        $attendance->delete();

        $study_plan_detail->calculateGrade();

        return response()->json([
            'message' => 'Attendance deleted successfully',
        ]);
    }
}
