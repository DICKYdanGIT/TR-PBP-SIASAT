<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('attendance_status')->insert([
            ['name' => 'Hadir'],
            ['name' => 'Izin'],
            ['name' => 'Sakit'],
            ['name' => 'Alfa'],
        ]);
    }
}
