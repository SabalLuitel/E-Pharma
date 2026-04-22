<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabTechnicianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $labTechnicianData = [
            [
                'name' => 'Lab King',
                'email' => 'labking@labking.com',
                'phone_no' => '98123728371',
                'user_id' => '6',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];
        DB::table('labtechnicians')->insert($labTechnicianData);
    }
}
