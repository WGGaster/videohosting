<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
                'channel_name' => 'Test Channel',
            ]);
        }

        Video::create([
            'user_id' => $user->id,
            'title' => 'Моё первое видео',
            'description' => 'Описание тестового видео',
            'file_path' => '/videos/sample.mp4',
            'duration' => 120,
            'views_count' => 42,
        ]);

        Video::create([
            'user_id' => $user->id,
            'title' => 'Второе видео',
            'description' => 'Ещё одно описание',
            'file_path' => '/videos/sample2.mp4',
            'duration' => 300,
            'views_count' => 17,
        ]);
    }
}