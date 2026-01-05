<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('configs')->insert([
            [
                'key' => 'output_folder',
                'value' => 'BCS50_PRELI_PRINT',
            ],
            [
                'key' => 'input_file_name',
                'value' => 'q4set.pdf',
            ],
        ]);
    }
}
