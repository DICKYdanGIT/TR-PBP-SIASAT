<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendance = Attendance::with([
            'study_plan_detail.study_plan.student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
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
            'study_plan_detail.study_plan.student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
            'attendance_status',
        ]);

        return response()->json([
            'data' => $attendance,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'attendance_status_id' => ['required', 'exists:attendance_status,id'],
            'attendance_date' => ['required', 'date'],
            'attendance_time' => ['required', 'date_format:Y-m-d\TH:i'],
            'lesson_material' => ['nullable', 'string'],
            'task_title' => ['nullable', 'string', 'max:255'],
            'task_description' => ['nullable', 'string', 'max:255'],
            'task_score' => ['nullable', 'integer', 'between:0,100'],
            'study_plan_detail_id' => ['required', 'exists:study_plan_details,id'],
            'meeting_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('attendances', 'meeting_number')
                    ->where(fn ($query) => $query->where('study_plan_detail_id', $request->input('study_plan_detail_id'))),
            ],
        ]);

        $attendance = Attendance::create($validated);

        $attendance->study_plan_detail->calculateGrade();

        $attendance->load([
            'study_plan_detail.study_plan.student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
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
            'meeting_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('attendances', 'meeting_number')
                    ->where(fn ($query) => $query->where('study_plan_detail_id', $request->input('study_plan_detail_id')))
                    ->ignore($attendance->id),
            ],
            'attendance_status_id' => ['required', 'exists:attendance_status,id'],
            'attendance_date' => ['required', 'date'],
            'attendance_time' => ['required', 'date_format:Y-m-d\TH:i'],
            'lesson_material' => ['nullable', 'string'],
            'task_title' => ['nullable', 'string', 'max:255'],
            'task_description' => ['nullable', 'string', 'max:255'],
            'task_score' => ['nullable', 'integer', 'between:0,100'],
            'study_plan_detail_id' => ['required', 'exists:study_plan_details,id'],
        ]);

        $previousStudyPlanDetail = $attendance->study_plan_detail;
        $attendance->update($validated);
        if ($previousStudyPlanDetail->id !== (int) $validated['study_plan_detail_id']) {
            $previousStudyPlanDetail->calculateGrade();
        }

        $attendance->unsetRelation('study_plan_detail');
        $attendance->study_plan_detail->calculateGrade();

        $attendance->load([
            'study_plan_detail.study_plan.student',
            'study_plan_detail.lecturer_course.course',
            'study_plan_detail.lecturer_course.lecturer',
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
