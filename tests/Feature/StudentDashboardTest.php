<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Study_plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_authentication(): void
    {
        $this->getJson('/api/student-dashboard')
            ->assertUnauthorized();
    }

    public function test_dashboard_returns_only_the_authenticated_students_data(): void
    {
        $role = Role::create(['name' => 'mahasiswa']);
        $user = User::create([
            'user_number' => 'S-100',
            'password' => 'password',
            'role_id' => $role->id,
        ]);
        $otherUser = User::create([
            'user_number' => 'S-200',
            'password' => 'password',
            'role_id' => $role->id,
        ]);
        $student = Student::create([
            'student_number' => 'S-100',
            'name' => 'Mahasiswa Satu',
            'user_id' => $user->id,
        ]);
        $otherStudent = Student::create([
            'student_number' => 'S-200',
            'name' => 'Mahasiswa Dua',
            'user_id' => $otherUser->id,
        ]);
        $semester = Semester::create([
            'semester_name' => 'Ganjil',
            'academic_year' => 2026,
        ]);
        $otherSemester = Semester::create([
            'semester_name' => 'Genap',
            'academic_year' => 2027,
        ]);
        $studyPlan = Study_plan::create([
            'student_id' => $student->id,
            'semester_id' => $semester->id,
        ]);
        Study_plan::create([
            'student_id' => $otherStudent->id,
            'semester_id' => $otherSemester->id,
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/student-dashboard')
            ->assertOk()
            ->assertJsonPath('data.student.student_number', 'S-100')
            ->assertJsonPath('data.study_plans.0.id', $studyPlan->id)
            ->assertJsonPath('data.study_plans.0.semester.semester_name', 'Ganjil')
            ->assertJsonMissing(['student_number' => 'S-200']);
    }
}
