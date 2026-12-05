<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register_student(Request $request)
    {
        $validated = $request->validate([
            'user_number' => ['required', 'string', 'max:20', 'unique:users,user_number'],
            'password' => ['required', 'string', 'min:5'],
            'batch_of' => ['required', 'integer', 'digits:4'],
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user = User::create([
            'user_number' => $validated['user_number'],
            'password' => $validated['password'],
            'role_id' => $validated['role_id'],
        ]);
        $student = Student::create([
            'student_number' => $validated['user_number'],
            'user_id' => $user->id,
            'batch_of' => $validated['batch_of'],
            'study_program_id' => $validated['study_program_id'],
        ]);

        $token = $user
            ->createToken(config('sanctum.token_name'))
            ->plainTextToken;

        return response()->json([
            'message' => 'Register successful',
            'token' => $token,
            'user' => $user,
            'student' => $student,
        ], 201);
    }


    public function register_lecturer(Request $request)
    {
        $validated = $request->validate([
            'user_number' => ['required', 'string', 'max:20', 'unique:users,user_number'],
            'password' => ['required', 'string', 'min:5'],
        ]);

        $user = User::create([
            'user_number' => $validated['user_number'],
            'password' => $validated['password'],
        ]);
        $lecturer = Lecturer::create([
            'lecturer_number' => $validated['user_number'],
            'user_id' => $user->id,
        ]);

        $token = $user
            ->createToken(config('sanctum.token_name'))
            ->plainTextToken;

        return response()->json([
            'message' => 'Register successful',
            'token' => $token,
            'user' => $user,
            'lecturer' => $lecturer,
        ], 201);
    }




    public function login(Request $request)
    {
        $validated = $request->validate([
            'user_number' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:5'],
        ]);

        $user = User::where('user_number', $validated['user_number'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'user_number' => ['Nomor pengguna atau password tidak sesuai.'],
            ]);
        }

        $token = $user
            ->createToken(config('sanctum.token_name'))
            ->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load('role'),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()
            ->currentAccessToken()
            ->delete();

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }
}
