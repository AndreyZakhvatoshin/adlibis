<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 news items using the factory
        News::factory(10)->create();
        
        // Optionally, create some specific news items
        News::factory()->create([
            'title' => 'Latest News Update',
            'description' => 'This is a sample news item for testing purposes.',
        ]);
        
        News::factory()->create([
            'title' => 'Breaking News',
            'description' => 'Another example news item with more detailed information.',
        ]);
    }
}