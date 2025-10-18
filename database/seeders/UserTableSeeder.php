<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use  App\Models\User;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // User::factory(100)->create();

       User::create(
            [
                'name' => 'ims1234',
                'email' => 'ims1234@nitc.com',
                'date_of _birth' => '2022-01-22',
                'password'=>bcrypt('captainamerica')

            ]
            ); 

 /*            User::create(
            [
                'name' => 'ims2',
                'email' => 'ims1@nitc.com',
                'date_of _birth' => '2022-01-22'
            ]
            );
             User::create(
            [
                'name' => 'ims3',
                'email' => 'ims1@nitc.com',
                'date_of _birth' => '2022-01-22'
            ]
            ); */
    }
}
