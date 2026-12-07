<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Study_plan;
use App\Models\Study_program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_endpoint_requires_authentication(): void
    {
        Role::create(['name' => 'admin']);

        $this->getJson('/api/roles')
            ->assertUnauthorized();
    }

    public function test_lecturer_registration_assigns_the_lecturer_role(): void
    {
        $role = Role::create(['name' => 'dosen']);

        $this->postJson('/api/auth/register-lecturer', [
            'user_number' => 'D-100',
            'password' => 'password',
            'name' => 'Dosen Demo',
            'email' => 'dosen@example.test',
        ])->assertCreated()
            ->assertJsonPath('lecturer.name', 'Dosen Demo')
            ->assertJsonPath('lecturer.email', 'dosen@example.test');

        $this->assertDatabaseHas('users', [
            'user_number' => 'D-100',
            'role_id' => $role->id,
        ]);
    }

    public function test_student_registration_cannot_assign_an_admin_role(): void
    {
        $role = Role::create(['name' => 'mahasiswa']);
        $adminRole = Role::create(['name' => 'admin']);
        $faculty = Faculty::create(['faculty_name' => 'Fakultas Demo']);
        $program = Study_program::create([
            'program_code' => '98',
            'program_name' => 'Program Mahasiswa',
            'faculty_id' => $faculty->id,
        ]);

        $this->postJson('/api/auth/register-student', [
            'user_number' => 'S-200',
            'password' => 'password',
            'batch_of' => 2025,
            'study_program_id' => $program->id,
            'role_id' => $adminRole->id,
        ])->assertCreated()
            ->assertJsonPath('student.student_number', 'S-200');

        $this->assertDatabaseHas('users', [
            'user_number' => 'S-200',
            'role_id' => $role->id,
        ]);
    }

    public function test_students_cannot_access_admin_data_endpoints(): void
    {
        $role = Role::create(['name' => 'mahasiswa']);
        $user = User::create([
            'user_number' => 'S-300',
            'password' => 'password',
            'role_id' => $role->id,
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/students')
            ->assertForbidden();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/faculties', ['faculty_name' => 'Terlarang'])
            ->assertForbidden();
    }

    public function test_course_credit_units_must_be_positive_and_within_a_semester_limit(): void
    {
        $role = Role::create(['name' => 'admin']);
        $user = User::create([
            'user_number' => 'A-300',
            'password' => 'password',
            'role_id' => $role->id,
        ]);
        $faculty = Faculty::create(['faculty_name' => 'Fakultas Demo']);
        $program = Study_program::create([
            'program_code' => '97',
            'program_name' => 'Program Validasi',
            'faculty_id' => $faculty->id,
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/courses', [
                'course_code' => 'IF102',
                'course_name' => 'Mata Kuliah Tidak Valid',
                'credit_units' => 0,
                'status' => true,
                'study_program_id' => $program->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('credit_units');
    }

    public function test_study_plan_list_includes_its_existing_detail_relation(): void
    {
        $role = Role::create(['name' => 'admin']);
        $user = User::create([
            'user_number' => 'A-100',
            'password' => 'password',
            'role_id' => $role->id,
        ]);
        $student = Student::create([
            'student_number' => 'S-100',
            'user_id' => $user->id,
        ]);
        $semester = Semester::create([
            'semester_name' => 'Ganjil',
            'academic_year' => 2026,
        ]);
        Study_plan::create([
            'student_id' => $student->id,
            'semester_id' => $semester->id,
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/study-plans')
            ->assertOk()
            ->assertJsonPath('data.0.semester.semester_name', 'Ganjil')
            ->assertJsonPath('data.0.study_plan_detail', []);
    }

    public function test_course_can_be_updated_without_changing_unique_values(): void
    {
        $role = Role::create(['name' => 'admin']);
        $user = User::create([
            'user_number' => 'A-200',
            'password' => 'password',
            'role_id' => $role->id,
        ]);
        $faculty = Faculty::create(['faculty_name' => 'Fakultas Demo']);
        $program = Study_program::create([
            'program_code' => '99',
            'program_name' => 'Program Demo',
            'faculty_id' => $faculty->id,
        ]);
        $course = Course::create([
            'course_code' => 'IF101',
            'course_name' => 'Pemrograman Web',
            'credit_units' => 3,
            'status' => true,
            'study_program_id' => $program->id,
        ]);

        $this->actingAs($user, 'sanctum')
            ->putJson("/api/courses/{$course->id}", [
                'course_code' => $course->course_code,
                'course_name' => $course->course_name,
                'credit_units' => $course->credit_units,
                'status' => false,
                'study_program_id' => $program->id,
            ])
            ->assertOk()
            ->assertJsonPath('data.course_code', 'IF101')
            ->assertJsonPath('data.status', false);
    }
}
