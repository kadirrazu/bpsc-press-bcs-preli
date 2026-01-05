<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('centers')->insert([
            [
                'center_code' => '101',
                'center_name' => 'Sher-E-Bangla Nagar Govt. Girls High School',
                'building' => 'Academic Building - 01',
                'room_no' => '1001',
                'start_reg' => '00000001',
                'end_reg' => '00000038',
                'number_of_candidate' => 38,
            ],
            [
                'center_code' => '101',
                'center_name' => 'Sher-E-Bangla Nagar Govt. Girls High School',
                'building' => 'Academic Building - 01',
                'room_no' => '1002',
                'start_reg' => '00000039',
                'end_reg' => '00000060',
                'number_of_candidate' => 22,
            ],
            [
                'center_code' => '101',
                'center_name' => 'Sher-E-Bangla Nagar Govt. Girls High School',
                'building' => 'Academic Building - 01',
                'room_no' => '1001',
                'start_reg' => '00000061',
                'end_reg' => '00000085',
                'number_of_candidate' => 25,
            ],
            [
                'center_code' => '102',
                'center_name' => 'Dhaka Mohila Polytechnique Institute',
                'building' => 'Civil Workshop Building',
                'room_no' => '310',
                'start_reg' => '00009111',
                'end_reg' => '00009135',
                'number_of_candidate' => 25,
            ],
            [
                'center_code' => '102',
                'center_name' => 'Dhaka Mohila Polytechnique Institute',
                'building' => 'Civil Workshop Building',
                'room_no' => '311',
                'start_reg' => '00009136',
                'end_reg' => '00009160',
                'number_of_candidate' => 25,
            ],
        ]);
    }
}
