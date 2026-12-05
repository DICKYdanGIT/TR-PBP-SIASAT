<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index()
        {
            $lecturer = Lecturer::latest()->get();

            return response()->json([
                'data' => $lecturer,
            ]);
        }

    public function show(Lecturer $lecturer)
        {
            return response()->json([
                'data' => $lecturer,
            ]);
        }

    public function update(Request $request, Lecturer $lecturer)
        {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['nullable', 'email', 'unique:lecturers,email'],
                'is_active' => ['boolean'],
            ]);

            $lecturer->update($validated);

            return response()->json([
                'message' => 'Lecturer updated successfully',
                'data' => $lecturer,
            ]);
        }


    public function destroy(Lecturer $lecturer)
        {
            $lecturer->delete();

            return response()->json([
                'message' => 'Lecturer deleted successfully',
            ]);
        }
}
