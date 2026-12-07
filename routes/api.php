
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

/*
POST   /api/auth/login
Login akun.
Input: "user_number" dan "password"

POST   /api/auth/register-student
Registrasi akun mahasiswa.

POST   /api/auth/register-lecturer
Registrasi akun dosen.

GET    /api/auth/me
Menampilkan akun yang sedang login.

POST   /api/auth/logout
Logout akun.
*/

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('/login', 'login');

    Route::post('/register-student', 'register_student');
    Route::post('/register-lecturer', 'register_lecturer');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', 'me');
        Route::post('/logout', 'logout');
    });
});

/*
GET /api/users
Menampilkan seluruh data user.
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/roles', function () {
        return response()->json([
            'data' => Role::query()->select('id', 'name')->orderBy('name')->get(),
        ]);
    });
});

Route::middleware(['auth:sanctum', 'role:mahasiswa'])
    ->get('/student-dashboard', [StudentController::class, 'dashboard']);

/*
|--------------------------------------------------------------------------
| FACULTY
|--------------------------------------------------------------------------
| GET     /api/faculties       : Menampilkan semua fakultas.
| POST    /api/faculties       : Menambah fakultas.
| GET     /api/faculties/{id}  : Menampilkan satu fakultas.
| PUT     /api/faculties/{id}  : Mengubah fakultas.
| DELETE  /api/faculties/{id}  : Menghapus fakultas.
|
| Input POST:
| {
|     "faculty_name": "Fakultas Teknologi Informasi"
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('faculties', FacultyController::class);
});

/*
|--------------------------------------------------------------------------
| STUDY PROGRAM
|--------------------------------------------------------------------------
| GET     /api/study-programs       : Menampilkan semua prodi.
| POST    /api/study-programs       : Menambah prodi.
| GET     /api/study-programs/{id}  : Menampilkan satu prodi.
| PUT     /api/study-programs/{id}  : Mengubah prodi.
| DELETE  /api/study-programs/{id}  : Menghapus prodi.
|
| Input POST:
| {
|     "program_code": "67",
|     "program_name": "Teknik Informatika",
|     "faculty_id": 1
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('study-programs', StudyProgramController::class);
});

/*
|--------------------------------------------------------------------------
| STUDENT
|--------------------------------------------------------------------------
| GET     /api/students       : Menampilkan semua mahasiswa.
| POST    /api/students       : Menambah mahasiswa.
| GET     /api/students/{id}  : Menampilkan satu mahasiswa.
| PUT     /api/students/{id}  : Mengubah mahasiswa.
| DELETE  /api/students/{id}  : Menghapus mahasiswa.
|
| Input POST:
| {
|     "student_number": "672024006",
|     "name": "Budi",
|     "batch_of": 2024,
|     "current_semester": 5,
|     "total_credits": 80,
|     "email": "budi@example.com",
|     "is_active": true,
|     "study_program_id": 1,
|     "user_id": 2
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('students', StudentController::class);
});

/*
|--------------------------------------------------------------------------
| LECTURER
|--------------------------------------------------------------------------
| GET     /api/lecturers       : Menampilkan semua dosen.
| POST    /api/lecturers       : Menambah dosen.
| GET     /api/lecturers/{id}  : Menampilkan satu dosen.
| PUT     /api/lecturers/{id}  : Mengubah dosen.
| DELETE  /api/lecturers/{id}  : Menghapus dosen.
|
| Input POST:
| {
|     "lecturer_number": "D001",
|     "name": "Andi",
|     "email": "andi@example.com",
|     "is_active": true,
|     "user_id": 3
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('lecturers', LecturerController::class);
});

/*
|--------------------------------------------------------------------------
| COURSE
|--------------------------------------------------------------------------
| GET     /api/courses       : Menampilkan semua mata kuliah.
| POST    /api/courses       : Menambah mata kuliah.
| GET     /api/courses/{id}  : Menampilkan satu mata kuliah.
| PUT     /api/courses/{id}  : Mengubah mata kuliah.
| DELETE  /api/courses/{id}  : Menghapus mata kuliah.
|
| Input POST:
| {
|     "course_code": "IF101",
|     "course_name": "Pemrograman Web",
|     "credit_units": 3,
|     "status": true,
|     "study_program_id": 1
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('courses', CourseController::class);
});

/*
|--------------------------------------------------------------------------
| SEMESTER
|--------------------------------------------------------------------------
| GET     /api/semesters       : Menampilkan semua semester.
| POST    /api/semesters       : Menambah semester.
| GET     /api/semesters/{id}  : Menampilkan satu semester.
| PUT     /api/semesters/{id}  : Mengubah semester.
| DELETE  /api/semesters/{id}  : Menghapus semester.
|
| Input POST:
| {
|     "semester_name": "Ganjil",
|     "academic_year": 2026,
|     "is_active": true
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('semesters', SemesterController::class);
});

/*
|--------------------------------------------------------------------------
| LECTURER COURSE (JADWAL KULIAH)
|--------------------------------------------------------------------------
| GET     /api/lecturer-courses       : Menampilkan semua jadwal.
| POST    /api/lecturer-courses       : Menambah jadwal kuliah.
| GET     /api/lecturer-courses/{id}  : Menampilkan satu jadwal.
| PUT     /api/lecturer-courses/{id}  : Mengubah jadwal.
| DELETE  /api/lecturer-courses/{id}  : Menghapus jadwal.
|
| Input POST:
| {
|     "lecturer_id": 1,
|     "course_id": 1,
|     "semester_id": 1,
|     "day": 1,
|     "time_start": "08:00",
|     "time_end": "10:30",
|     "room": "R101",
|     "status": true
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('lecturer-courses', LecturerCourseController::class);
});

/*
|--------------------------------------------------------------------------
| PROSES AKADEMIK B
|--------------------------------------------------------------------------
| Semua proses akademik B dilakukan oleh Admin.
*/

/*
|--------------------------------------------------------------------------
| STUDY PLAN (KST)
|--------------------------------------------------------------------------
| GET     /api/study-plans       : Menampilkan semua KST.
| POST    /api/study-plans       : Membuat KST mahasiswa.
| GET     /api/study-plans/{id}  : Menampilkan satu KST.
| PUT     /api/study-plans/{id}  : Mengubah KST.
| DELETE  /api/study-plans/{id}  : Menghapus KST.
|
| Input POST:
| {
|     "status": true,
|     "student_id": 1,
|     "semester_id": 1
| }
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('study-plans', StudyPlanController::class);
});

/*
|--------------------------------------------------------------------------
| STUDY PLAN DETAIL (MATA KULIAH DALAM KST)
|--------------------------------------------------------------------------
| GET     /api/study-plan-details       : Menampilkan detail KST.
| POST    /api/study-plan-details       : Menambahkan mata kuliah ke KST.
| GET     /api/study-plan-details/{id}  : Menampilkan satu detail KST.
| PUT     /api/study-plan-details/{id}  : Mengubah detail KST.
| DELETE  /api/study-plan-details/{id}  : Menghapus detail KST.
|
| Input POST:
| {
|     "study_plan_id": 1,
|     "lecturer_course_id": 1
| }
|
| Proteksi:
| - Semester KST harus sama dengan semester jadwal.
| - Jadwal kuliah harus aktif.
| - Tidak boleh mengambil jadwal yang sama dua kali dalam satu KST.
| - Total SKS dibatasi berdasarkan matriks IPK dan IPS semester sebelumnya.
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('study-plan-details', StudyPlanDetailController::class);
});

/*
|--------------------------------------------------------------------------
| ATTENDANCE (KEHADIRAN DAN TUGAS)
|--------------------------------------------------------------------------
| GET     /api/attendances       : Menampilkan semua attendance.
| POST    /api/attendances       : Menambah attendance dan tugas.
| GET     /api/attendances/{id}  : Menampilkan satu attendance.
| PUT     /api/attendances/{id}  : Mengubah attendance dan nilai tugas.
| DELETE  /api/attendances/{id}  : Menghapus attendance.
|
| Input POST:
| {
|     "meeting_number": 1,
|     "attendance_status_id": 1,
|     "attendance_date": "2026-12-06",
|     "attendance_time": "2026-12-06T08:00",
|     "lesson_material": "Pengenalan Laravel",
|     "task_title": "Tugas CRUD",
|     "task_description": "Membuat CRUD menggunakan Laravel",
|     "task_score": 90,
|     "study_plan_detail_id": 1
| }
|
| task_score:
| - Nilai antara 0 sampai 100.
| - Boleh null jika belum dinilai.
|
| Nilai akhir KST dihitung otomatis:
| - total_score  : Rata-rata nilai tugas, dibulatkan ke bawah.
| - grade_letter : Nilai huruf A, AB, B, BC, C, CD, D, atau E.
| - is_passed    : Status kelulusan berdasarkan nilai minimum C.
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/attendance-statuses', function () {
        return response()->json([
            'data' => Attendance_status::query()->select('id', 'name')->orderBy('id')->get(),
        ]);
    });

    Route::apiResource('attendances', AttendanceController::class);
});
