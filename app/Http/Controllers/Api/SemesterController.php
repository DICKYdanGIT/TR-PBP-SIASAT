<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index()
    {
        $semesters = Semester::latest()->get();

        return response()->json([
            'data' => $semesters,
        ]);
    }
    public function show(Semester $semester)
    {
        return response()->json([
            'data' => $semester,
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'semester_name' => ['required','string','in:Ganjil,Genap'],
            'academic_year' => ['required', 'integer', 'digits:4'],
            'is_active' => ['boolean'],
        ]);

        $semester = Semester::create($validated);

        return response()->json([
            'message' => 'Semester created successfully',
            'data' => $semester,
        ], 201);
    }

    public function update(Request $request, Semester $semester)
        {
            $validated = $request->validate([
                'semester_name' => ['required','string','in:Ganjil,Genap'],
                'academic_year' => ['required','string'],
                'is_active' => ['boolean'],
            ]);

            $semester->update($validated);

            return response()->json([
                'message' => 'Semester updated successfully',
                'data' => $semester,
            ]);
        }

    public function destroy(Semester $semester)
        {
            $semester->delete();

            return response()->json([
                'message' => 'Semester deleted successfully',
            ]);
        }
}
