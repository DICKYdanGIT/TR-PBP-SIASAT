<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Models\Role;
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
            'batch_of' => ['required', 'integer', 'between:1900,'.(now()->year + 1)],
            'study_program_id' => ['required', 'exists:study_programs,id'],
        ]);

        $role = Role::where('name', 'mahasiswa')->firstOrFail();
        $user = User::create([
            'user_number' => $validated['user_number'],
            'password' => $validated['password'],
            'role_id' => $role->id,
        ]);
        $student = Student::create([
            'student_number' => $validated['user_number'],
            'user_id' => $user->id,
            'batch_of' => $validated['batch_of'],
            'study_program_id' => $validated['study_program_id'],
        ]);

        $token = $user
            ->createToken($this->tokenName())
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
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:lecturers,email'],
        ]);

        $role = Role::where('name', 'dosen')->firstOrFail();
        $user = User::create([
            'user_number' => $validated['user_number'],
            'password' => $validated['password'],
            'role_id' => $role->id,
        ]);
        $lecturer = Lecturer::create([
            'lecturer_number' => $validated['user_number'],
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'user_id' => $user->id,
        ]);

        $token = $user
            ->createToken($this->tokenName())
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
            ->createToken($this->tokenName())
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

    private function tokenName(): string
    {
        return config('sanctum.token_name') ?: 'api-token';
    }
}
