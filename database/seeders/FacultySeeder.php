<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('faculties')->insert([
            [
                'faculty_name' => 'Fakultas Teknologi Informasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'faculty_name' => 'Fakultas Hukum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
