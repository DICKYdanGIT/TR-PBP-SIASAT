<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudyProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('study_programs')->insert([
            [
                'program_code' => '67',
                'program_name' => 'Teknik Informaika',
                'faculty_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'program_code' => '68',
                'program_name' => 'Sistem Informasi',
                'faculty_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'program_code' => '69',
                'program_name' => 'Desain Komunikasi Visual',
                'faculty_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
