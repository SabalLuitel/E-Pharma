<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $userData = [
            [
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'email_verified_at' => null,
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'remember_token' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'User',
                'email' => 'user@user.com',
                'email_verified_at' => null,
                'password' => Hash::make('user'),
                'role' => 'user',
                'remember_token' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'DoctorPrasad',
                'email' => 'doctor@doctor.com',
                'email_verified_at' => null,
                'password' => Hash::make('doctor'),
                'role' => 'doctor',
                'remember_token' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'DoctorPraveen',
                'email' => 'doctor1@doctor.com',
                'email_verified_at' => null,
                'password' => Hash::make('doctor'),
                'role' => 'doctor',
                'remember_token' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'DoctorPrashant',
                'email' => 'doctor2@doctor.com',
                'email_verified_at' => null,
                'password' => Hash::make('doctor'),
                'role' => 'doctor',
                'remember_token' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Lab King',
                'email' => 'labking@labking.com',
                'email_verified_at' => null,
                'password' => Hash::make('labking'),
                'role' => 'labtechnician',
                'remember_token' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Medic',
                'email' => 'medic@medic.com',
                'email_verified_at' => null,
                'password' => Hash::make('medic'),
                'role' => 'medic',
                'remember_token' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];
        DB::table('users')->insert($userData);
    }
}
