<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('exams')->insert([
            'exam_title' => '50th BCS Examination - 2026',
            'exam_type' => 'Priliminary',
            'exam_date' => '2026-01-31',
            'exam_time' => '10:00:00',
            'number_of_center' => 185,
            'total_candidate' => 299325,
            'status' => 'current',
        ]);
    }
}
