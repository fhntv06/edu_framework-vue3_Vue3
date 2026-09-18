<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создание admin и creator
        User::factory()->assignAdmin()->create();
        User::factory()
            ->has(Post::factory()->count(3), 'posts')
            ->assignCreator()
            ->create([
                'login' => 'creator',
                'email' => 'creator@example.com',
            ]);
    }
}
