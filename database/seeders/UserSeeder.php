<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(array(
            array(
                'name' => 'Admin Jay',
                'email' => 'admin@gmail.com',
                'phone' => '1243788',
                'nik' => '261829',
                'gender' => 'male',
                'role' => 'admin',
                // bcrypt itu buat nge-secure password dan satu lagi ada hash::make()
                'password' => bcrypt('1233563')
            ),
            array(
                'name' => 'User Jungwon',
                'email' => 'user@gmail.com',
                'phone' => '2638371',
                'nik' => '29830178',
                'gender' => 'male',
                'role' => 'user',
                'password' => bcrypt('8273517')
            )
        ));
    }
}
