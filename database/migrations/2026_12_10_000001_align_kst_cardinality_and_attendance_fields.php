<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_plans', function (Blueprint $table) {
            $table->dropUnique('study_plans_student_id_unique');
            $table->dropUnique('study_plans_semester_id_unique');
            $table->unique(['student_id', 'semester_id']);
        });

        foreach (DB::table('study_plan_details')->get(['id', 'total_score']) as $detail) {
            if ($detail->total_score === null) {
                continue;
            }

            DB::table('study_plan_details')
                ->where('id', $detail->id)
                ->update(['total_score' => (int) floor((float) $detail->total_score)]);
        }

        Schema::table('study_plan_details', function (Blueprint $table) {
            $table->dropUnique('study_plan_details_study_plan_id_unique');
            $table->dropUnique('study_plan_details_lecturer_course_id_unique');
            $table->unique(['study_plan_id', 'lecturer_course_id']);
            $table->unsignedInteger('total_score')->nullable()->change();
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_meeting_number_unique');
            $table->dropUnique('attendances_study_plan_detail_id_unique');
            $table->unique(['study_plan_detail_id', 'meeting_number']);
            $table->timestamp('attendance_time_new')->nullable();
        });

        foreach (DB::table('attendances')->get(['id', 'task_score']) as $attendance) {
            if ($attendance->task_score === null) {
                continue;
            }

            DB::table('attendances')
                ->where('id', $attendance->id)
                ->update(['task_score' => (int) floor((float) $attendance->task_score)]);
        }

        foreach (DB::table('attendances')->get(['id', 'attendance_date', 'attendance_time']) as $attendance) {
            if ($attendance->attendance_time === null) {
                continue;
            }

            DB::table('attendances')
                ->where('id', $attendance->id)
                ->update([
                    'attendance_time_new' => Carbon::parse($attendance->attendance_date.' '.$attendance->attendance_time)
                        ->format('Y-m-d H:i:s'),
                ]);
        }

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('attendance_time');
            $table->renameColumn('attendance_time_new', 'attendance_time');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->unsignedInteger('task_score')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_study_plan_detail_id_meeting_number_unique');
            $table->unique('meeting_number');
            $table->unique('study_plan_detail_id');
            $table->time('attendance_time_old')->nullable();
        });

        foreach (DB::table('attendances')->get(['id', 'attendance_time']) as $attendance) {
            if ($attendance->attendance_time === null) {
                continue;
            }

            DB::table('attendances')
                ->where('id', $attendance->id)
                ->update([
                    'attendance_time_old' => Carbon::parse($attendance->attendance_time)->format('H:i:s'),
                ]);
        }

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('attendance_time');
            $table->renameColumn('attendance_time_old', 'attendance_time');
            $table->decimal('task_score', 5, 2)->nullable()->change();
        });

        Schema::table('study_plan_details', function (Blueprint $table) {
            $table->dropUnique('study_plan_details_study_plan_id_lecturer_course_id_unique');
            $table->unique('study_plan_id');
            $table->unique('lecturer_course_id');
            $table->decimal('total_score', 5, 2)->nullable()->change();
        });

        Schema::table('study_plans', function (Blueprint $table) {
            $table->dropUnique('study_plans_student_id_semester_id_unique');
            $table->unique('student_id');
            $table->unique('semester_id');
        });
    }
};
