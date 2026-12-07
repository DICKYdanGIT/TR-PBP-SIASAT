<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with([
            'role',
            'student.study_program',
            'lecturer',
        ])->get();

        return response()->json([
            'message' => 'User data get successfully',
            'data' => $users,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:5'],
        ]);

        $user->update($validated);
        $user->tokens()->delete();

        return response()->json([
            'message' => 'User updated successfully',
            'data' => $user->load('role'),
        ]);
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return response()->json([
                'message' => 'Akun yang sedang digunakan tidak dapat dihapus.',
            ], 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }
}
