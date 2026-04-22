<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departmentData = [
            [
                'img' => '1691941660.png',
                'depart_name' => 'ENT',
                'about' => 'ear nose and throat',
                'description' => 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Suscipit consequuntur corporis ipsam eaque aperiam laborum ab libero minima illum obcaecati. Commodi fugiat nemo tempore! Corrupti rerum iusto tempora illum quisquam, temporibus minus saepe eius fuga placeat magni ea impedit consequuntur debitis, quam totam, maiores ratione itaque non asperiores ipsum? Distinctio? ',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'img' => '1691941660.png',
                'depart_name' => 'Gyno',
                'about' => 'Gynocology',
                'description' => 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Suscipit consequuntur corporis ipsam eaque aperiam laborum ab libero minima illum obcaecati. Commodi fugiat nemo tempore! Corrupti rerum iusto tempora illum quisquam, temporibus minus saepe eius fuga placeat magni ea impedit consequuntur debitis, quam totam, maiores ratione itaque non asperiores ipsum? Distinctio? ',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'img' => '1691941660.png',
                'depart_name' => 'Blood',
                'about' => 'Blood',
                'description' => 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Suscipit consequuntur corporis ipsam eaque aperiam laborum ab libero minima illum obcaecati. Commodi fugiat nemo tempore! Corrupti rerum iusto tempora illum quisquam, temporibus minus saepe eius fuga placeat magni ea impedit consequuntur debitis, quam totam, maiores ratione itaque non asperiores ipsum? Distinctio? ',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ];
        DB::table('departments')->insert($departmentData);
    }
}
