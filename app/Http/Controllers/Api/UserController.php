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
}
