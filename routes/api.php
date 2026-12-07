
<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\FacultyController;
use App\Http\Controllers\Api\LecturerController;
use App\Http\Controllers\Api\LecturerCourseController;
use App\Http\Controllers\Api\SemesterController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\StudyPlanController;
use App\Http\Controllers\Api\StudyPlanDetailController;
use App\Http\Controllers\Api\StudyProgramController;
use App\Http\Controllers\Api\UserController;
use App\Models\Attendance_status;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::get('/check', function () {
    return response()->json([
        'message' => 'Siasat PBP Laravel API is running',
    ]);
});


Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('/login', 'login');

    Route::post('/register-student', 'register_student');
    Route::post('/register-lecturer', 'register_lecturer');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', 'me');
        Route::post('/logout', 'logout');
    });
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('users', UserController::class)->only(['index', 'update', 'destroy']);
    Route::get('/roles', function () {
        return response()->json([
            'data' => Role::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    });
});

Route::middleware(['auth:sanctum', 'role:mahasiswa'])
    ->get('/student-dashboard', [StudentController::class, 'dashboard']);


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('faculties', FacultyController::class);
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('study-programs', StudyProgramController::class);
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('students', StudentController::class);
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('lecturers', LecturerController::class);
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('courses', CourseController::class);
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('semesters', SemesterController::class);
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('lecturer-courses', LecturerCourseController::class);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('study-plans', StudyPlanController::class);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('study-plan-details', StudyPlanDetailController::class);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/attendance-statuses', function () {
        return response()->json([
            'data' => Attendance_status::query()->select('id', 'name')->orderBy('id')->get(),
        ]);
    });

    Route::apiResource('attendances', AttendanceController::class);
});
