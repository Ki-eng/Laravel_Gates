<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = collect([
            [
                'name' => 'aimun',
                'email'=> 'aimun@gmail.com',
                'password' => 'aimun',
                'age' => 22,
                'role' => 'author',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'kiran',
                'email'=> 'kiran@gmail.com',
                'password' => 'kiran',
                'age' => 24,
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'sumbal',
                'email'=> 'sumbal@gmail.com',
                'password' => 'sumbal',
                'age' => 22,
                'role' => 'author',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'waseem',
                'email'=> 'waseem@gmail.com',
                'password' => 'waseem',
                'age' => 25,
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ]
            ]);

            $users->each(function($user){
                User::insert($user);
            });
    }
}
