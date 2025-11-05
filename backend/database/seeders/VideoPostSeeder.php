<?php

namespace Database\Seeders;

use App\Models\VideoPost;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VideoPostSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 video posts using the factory
        VideoPost::factory(10)->create();
        
        // Optionally, create some specific video posts
        VideoPost::factory()->create([
            'title' => 'Introduction Video',
            'description' => 'This is a sample video post for testing purposes.',
        ]);
        
        VideoPost::factory()->create([
            'title' => 'Tutorial Video',
            'description' => 'An educational video post with detailed instructions.',
        ]);
    }
}