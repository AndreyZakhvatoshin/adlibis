<?php

declare(strict_types=1);

namespace App\UseCases;

use App\Dto\UpdateCommentDto;
use App\Models\Comment;

class UpdateCommentCase
{
    public function __invoke(Comment $comment, UpdateCommentDto $dto): Comment
    {
        $comment->update($dto->toArray());
        $comment->fresh();

        return $comment;
    }
}
