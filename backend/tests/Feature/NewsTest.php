<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    public function testGetNewsWithComments(): void
    {
        $news = News::factory()->create();
        $user = User::factory()->create();

        $topLevelComment = Comment::factory()->create([
            'commentable_type' => 'news',
            'commentable_id' => $news->id,
            'user_id' => $user->id,
            'parent_id' => null,
        ]);

        $childComment = Comment::factory()->create([
            'commentable_type' => 'news',
            'commentable_id' => $news->id,
            'user_id' => $user->id,
            'parent_id' => $topLevelComment->id,
        ]);

        $response = $this->getJson("/api/news/{$news->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([ 'data' =>
                ['news' => [
                    'id',
                    'title',
                    'description',
                    'created_at',
                    'updated_at',
                ],
                'comments' => [
                    '*' => [
                        'id',
                        'comment',
                        'user' => [
                            'id',
                            'name',
                        ],
                        'created_at',
                        'children' => [
                            '*' => [
                                'id',
                                'comment',
                                'user' => [
                                    'id',
                                    'name',
                                ],
                                'created_at',
                            ]
                        ]
                    ]
                ]]
            ]);
    }

    public function testGetNewsWithPagination(): void
    {
        $news = News::factory()->create();
        $user = User::factory()->create();

        // Create multiple top-level comments
        Comment::factory(15)->create([
            'commentable_type' => 'news',
            'commentable_id' => $news->id,
            'user_id' => $user->id,
            'parent_id' => null,
        ]);

        $response = $this->getJson("/api/news/{$news->id}?per_page=5");

        $response->assertStatus(200);
    }

    public function testGetNonExistentNewsReturnsNotFound(): void
    {
        $response = $this->getJson('/api/news/999');

        $response->assertStatus(404);
    }
}
