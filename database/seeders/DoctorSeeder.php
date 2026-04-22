<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctorSeeder = [
            [
                'name' => 'Doctor Prasad',
                'img' => '-1691941719.jpg',
                'specialization' => 'Ear Nose Throat',
                'department_id' => '1',
                'user_id' => '3',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Doctor Praveen',
                'img' => '-1691941719.jpg',
                'specialization' => 'Gynocologyist',
                'department_id' => '2',
                'user_id' => '4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Doctor Prashant',
                'img' => '-1691941719.jpg',
                'specialization' => 'Blood',
                'department_id' => '3',
                'user_id' => '5',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ];
        DB::table('doctors')->insert($doctorSeeder);
    }
}
