<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function testAuthenticatedUserCanCreateComment(): void
    {
        $user = User::factory()->create();
        $news = News::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/comment', [
                'comment' => 'This is a test comment',
                'commentable_type' => 'news',
                'commentable_id' => $news->id,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['data' =>
                ['id',
                'comment',
                'user' => [
                    'id',
                    'name',
                ],]
            ]);

        $this->assertDatabaseHas('comments', [
            'comment' => 'This is a test comment',
            'commentable_type' => News::class,
            'commentable_id' => $news->id,
            'user_id' => $user->id,
        ]);
    }

    public function testAuthenticatedUserCanDeleteOwnComment(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/comment/{$comment->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('comments', [
            'id' => $comment->id,
        ]);
    }

    public function testUnauthenticatedUserCannotCreateComment(): void
    {
        $response = $this->postJson('/api/comment', [
            'comment' => 'This should fail',
            'commentable_type' => 'news',
            'commentable_id' => 1,
        ]);

        $response->assertStatus(401);
    }

    public function testUnauthenticatedUserCannotUpdateComment(): void
    {
        $comment = Comment::factory()->create();

        $response = $this->putJson("/api/comment/{$comment->id}", [
            'comment' => 'This should fail',
        ]);

        $response->assertStatus(401);
    }

    public function testUnauthenticatedUserCannotDeleteComment(): void
    {
        $comment = Comment::factory()->create();

        $response = $this->deleteJson("/api/comment/{$comment->id}");

        $response->assertStatus(401);
    }
}
