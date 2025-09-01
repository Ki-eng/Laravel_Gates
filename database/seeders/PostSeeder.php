<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = collect([
            [
                'title' => 'news title one',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title two',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title three',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 8,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title four',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 9,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title five',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title six',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title seven',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title eight',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 8,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title nine',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 9,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'news title ten',
                'description' => 'lorem ipsem jnhbg ghbvf dfreg',
                'user_id' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ]
            ]);

            $posts->each(function($post){
                Post::insert($post);
            });
    }
}
