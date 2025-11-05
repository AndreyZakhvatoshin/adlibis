<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\User;
use App\Models\VideoPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoPostTest extends TestCase
{
    use RefreshDatabase;

    public function testGetVideoPostWithComments(): void
    {
        $videoPost = VideoPost::factory()->create();
        $user = User::factory()->create();

        $topLevelComment = Comment::factory()->create([
            'commentable_type' => 'video_post',
            'commentable_id' => $videoPost->id,
            'user_id' => $user->id,
            'parent_id' => null,
        ]);

        $childComment = Comment::factory()->create([
            'commentable_type' => 'video_post',
            'commentable_id' => $videoPost->id,
            'user_id' => $user->id,
            'parent_id' => $topLevelComment->id,
        ]);

        $response = $this->getJson("/api/videopost/{$videoPost->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'video_post' => [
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
                    ]
                ]


            ]);
    }

    public function testGetVideoPostWithPagination(): void
    {
        $videoPost = VideoPost::factory()->create();
        $user = User::factory()->create();

        // Create multiple top-level comments
        Comment::factory(15)->create([
            'commentable_type' => 'video_post',
            'commentable_id' => $videoPost->id,
            'user_id' => $user->id,
            'parent_id' => null,
        ]);

        $response = $this->getJson("/api/videopost/{$videoPost->id}");

        $response->assertStatus(200);
    }

    public function testGetNonExistentVideoPostReturnsNotFound(): void
    {
        $response = $this->getJson('/api/videopost/999');

        $response->assertStatus(404);
    }
}
