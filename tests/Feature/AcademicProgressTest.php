<?php

namespace Tests\Feature;

use App\Models\Attendance_status;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\Lecturer_course;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Study_plan;
use App\Models\Study_plan_detail;
use App\Models\Study_program;
use App\Models\User;
use App\Services\AcademicProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_uksw_grade_boundaries_are_applied(): void
    {
        $this->assertSame('A', AcademicProgress::gradeForScore(80));
        $this->assertSame('AB', AcademicProgress::gradeForScore(79));
        $this->assertSame('B', AcademicProgress::gradeForScore(70));
        $this->assertSame('BC', AcademicProgress::gradeForScore(65));
        $this->assertSame('C', AcademicProgress::gradeForScore(60));
        $this->assertSame('CD', AcademicProgress::gradeForScore(55));
        $this->assertSame('D', AcademicProgress::gradeForScore(50));
        $this->assertSame('E', AcademicProgress::gradeForScore(49));
    }

    public function test_credit_limit_uses_cumulative_gpa_and_previous_kst_ips(): void
    {
        [$student, $program, $lecturer] = $this->academicActors();
        $previousSemester = Semester::create([
            'semester_name' => 'Ganjil',
            'academic_year' => 2025,
        ]);
        $currentSemester = Semester::create([
            'semester_name' => 'Genap',
            'academic_year' => 2025,
        ]);
        $previousPlan = Study_plan::create([
            'student_id' => $student->id,
            'semester_id' => $previousSemester->id,
        ]);

        $bCourse = $this->course($program, 'IF201', 'Algoritma', 4);
        $cCourse = $this->course($program, 'IF202', 'Basis Data', 1);
        $bSchedule = $this->schedule($lecturer, $bCourse, $previousSemester);
        $cSchedule = $this->schedule($lecturer, $cCourse, $previousSemester);
        Study_plan_detail::create([
            'study_plan_id' => $previousPlan->id,
            'lecturer_course_id' => $bSchedule->id,
            'total_score' => 70,
            'grade_letter' => 'B',
            'is_passed' => true,
        ]);
        Study_plan_detail::create([
            'study_plan_id' => $previousPlan->id,
            'lecturer_course_id' => $cSchedule->id,
            'total_score' => 60,
            'grade_letter' => 'C',
            'is_passed' => true,
        ]);
        $otherStudentUser = User::create([
            'user_number' => 'S-101',
            'password' => 'password',
            'role_id' => $student->user->role_id,
        ]);
        $otherStudent = Student::create([
            'student_number' => 'S-101',
            'user_id' => $otherStudentUser->id,
            'study_program_id' => $program->id,
        ]);
        $otherPlan = Study_plan::create([
            'student_id' => $otherStudent->id,
            'semester_id' => $previousSemester->id,
        ]);
        Study_plan_detail::create([
            'study_plan_id' => $otherPlan->id,
            'lecturer_course_id' => $bSchedule->id,
            'grade_letter' => 'B',
            'is_passed' => true,
        ]);

        $this->assertSame(16, app(AcademicProgress::class)->maximumCredits(
            $student->fresh(),
            $currentSemester,
        ));

        $adminRole = Role::create(['name' => 'admin']);
        $admin = User::create([
            'user_number' => 'A-100',
            'password' => 'password',
            'role_id' => $adminRole->id,
        ]);
        $currentPlan = Study_plan::create([
            'student_id' => $student->id,
            'semester_id' => $currentSemester->id,
        ]);
        $oversizedCourse = $this->course($program, 'IF203', 'KST Terlalu Besar', 17);
        $oversizedSchedule = $this->schedule($lecturer, $oversizedCourse, $currentSemester);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/study-plan-details', [
                'study_plan_id' => $currentPlan->id,
                'lecturer_course_id' => $oversizedSchedule->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('lecturer_course_id');
    }

    public function test_attendance_creates_multiple_meetings_and_updates_grade_and_gpa(): void
    {
        [$student, $program, $lecturer] = $this->academicActors();
        $adminRole = Role::create(['name' => 'admin']);
        $admin = User::create([
            'user_number' => 'A-200',
            'password' => 'password',
            'role_id' => $adminRole->id,
        ]);
        $semester = Semester::create([
            'semester_name' => 'Ganjil',
            'academic_year' => 2026,
        ]);
        $plan = Study_plan::create([
            'student_id' => $student->id,
            'semester_id' => $semester->id,
        ]);
        $course = $this->course($program, 'IF301', 'Pemrograman', 3);
        $schedule = $this->schedule($lecturer, $course, $semester);
        $status = Attendance_status::create(['name' => 'Hadir']);
        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/study-plan-details', [
                'study_plan_id' => $plan->id,
                'lecturer_course_id' => $schedule->id,
            ])
            ->assertCreated();

        $detail = Study_plan_detail::firstOrFail();
        $baseAttendance = [
            'attendance_status_id' => $status->id,
            'attendance_date' => '2026-09-01',
            'attendance_time' => '2026-09-01T10:00',
            'study_plan_detail_id' => $detail->id,
            'task_score' => 79,
        ];

        $this->postJson('/api/attendances', $baseAttendance + ['meeting_number' => 1])
            ->assertCreated()
            ->assertJsonPath('data.study_plan_detail.grade_letter', 'AB');

        $this->postJson('/api/attendances', array_replace($baseAttendance, [
            'meeting_number' => 2,
            'task_score' => 80,
        ]))->assertCreated();

        $this->assertDatabaseCount('attendances', 2);
        $this->assertDatabaseHas('study_plan_details', [
            'id' => $detail->id,
            'total_score' => 79,
            'grade_letter' => 'AB',
        ]);
        $this->assertEquals(3.5, (float) $student->fresh()->cummulative_gpa);
    }

    private function academicActors(): array
    {
        $studentRole = Role::create(['name' => 'mahasiswa']);
        $lecturerRole = Role::create(['name' => 'dosen']);
        $studentUser = User::create([
            'user_number' => 'S-100',
            'password' => 'password',
            'role_id' => $studentRole->id,
        ]);
        $lecturerUser = User::create([
            'user_number' => 'D-100',
            'password' => 'password',
            'role_id' => $lecturerRole->id,
        ]);
        $faculty = Faculty::create(['faculty_name' => 'Fakultas Akademik']);
        $program = Study_program::create([
            'program_code' => '97',
            'program_name' => 'Program Akademik',
            'faculty_id' => $faculty->id,
        ]);
        $student = Student::create([
            'student_number' => 'S-100',
            'name' => 'Mahasiswa Tes',
            'user_id' => $studentUser->id,
            'study_program_id' => $program->id,
            'cummulative_gpa' => 2.30,
        ]);
        $lecturer = Lecturer::create([
            'lecturer_number' => 'D-100',
            'name' => 'Dosen Tes',
            'is_active' => true,
            'user_id' => $lecturerUser->id,
        ]);

        return [$student, $program, $lecturer];
    }

    private function course(Study_program $program, string $code, string $name, int $credits): Course
    {
        return Course::create([
            'course_code' => $code,
            'course_name' => $name,
            'credit_units' => $credits,
            'status' => true,
            'study_program_id' => $program->id,
        ]);
    }

    private function schedule(Lecturer $lecturer, Course $course, Semester $semester): Lecturer_course
    {
        return Lecturer_course::create([
            'lecturer_id' => $lecturer->id,
            'course_id' => $course->id,
            'semester_id' => $semester->id,
            'day' => 1,
            'time_start' => '08:00:00',
            'time_end' => '10:00:00',
            'room' => 'R101',
            'status' => true,
        ]);
    }
}
