<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacultyController extends Controller
{
    public function index()
        {
            $faculty = Faculty::with('study_program')
                ->latest()->get();

            return response()->json([
                'data' => $faculty,
            ]);
        }

    public function show(Faculty $faculty)
        {
            $faculty->load('study_program');

            return response()->json([
                'data' => $faculty,
            ]);
        }

    public function store(Request $request)
        {
            $validated = $request->validate([
                'faculty_name' => ['required', 'string', 'max:255', 'unique:faculties,faculty_name'],
            ]);

            $faculty = Faculty::create($validated);

            $faculty->load('study_program:id,program_code,program_name');

            return response()->json([
                'message' => 'Faculty created successfully',
                'faculty' => $faculty,
            ], 201);
        }

    public function update(Request $request, Faculty $faculty)
        {
            $validated = $request->validate([
                'faculty_name' => ['required', 'string', 'max:255', Rule::unique('faculties', 'faculty_name')->ignore($faculty->id)],
            ]);

            $faculty->update($validated);

            $faculty->load('study_program:id,program_code,program_name');

            return response()->json([
                'message' => 'Faculty updated successfully',
                'data' => $faculty,
            ]);
        }


    public function destroy(Faculty $faculty)
        {
            $faculty->delete();

            return response()->json([
                'message' => 'Faculty deleted successfully',
            ]);
        }
}
