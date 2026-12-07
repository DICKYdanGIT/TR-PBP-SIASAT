<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Study_program;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudyProgramController extends Controller
{
    public function index()
        {
            $study_program = Study_program::with('faculty:id,faculty_name')
                ->latest()
                ->get();

            return response()->json([
                'data' => $study_program,
            ]);
        }

    public function show(Study_program $study_program)
        {
            $study_program->load('faculty:id,faculty_name');

            return response()->json([
                'data' => $study_program,
            ]);
        }

    public function store(Request $request)
        {
            $validated = $request->validate([
                'program_code' => ['required', 'string', 'max:2', 'unique:study_programs,program_code'],
                'program_name' => ['required', 'string', 'max:255', 'unique:study_programs,program_name'],
                'faculty_id' => ['required', 'exists:faculties,id'],
            ]);

            $study_program = Study_program::create($validated);

            $study_program->load('faculty:id,faculty_name');

            return response()->json([
                'message' => 'Study program created successfully',
                'data' => $study_program,
            ], 201);
        }

    public function update(Request $request, Study_program $study_program)
        {
            $validated = $request->validate([
                'program_code' => ['required', 'string', 'max:2', Rule::unique('study_programs', 'program_code')->ignore($study_program->id)],
                'program_name' => ['required', 'string', 'max:255', Rule::unique('study_programs', 'program_name')->ignore($study_program->id)],
                'faculty_id' => ['required', 'exists:faculties,id'],
            ]);

            $study_program->update($validated);

            $study_program->load('faculty:id,faculty_name');

            return response()->json([
                'message' => 'Study program updated successfully',
                'data' => $study_program,
            ]);
        }

    public function destroy(Study_program $study_program)
        {
            $study_program->delete();
            return response()->json([
                'message' => 'Study program deleted successfully',
            ]);
        }
}
