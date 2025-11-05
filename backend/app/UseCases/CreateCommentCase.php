<?php

declare(strict_types=1);

namespace App\UseCases;

use App\Dto\CreateCommentDto;
use App\Enums\CommentableType;
use App\Models\User;

class CreateCommentCase
{
    public function __invoke(User $user, CreateCommentDto $dto)
    {
        $modelClass = CommentableType::from($dto->commentable_type)->modelClass();

        return $modelClass::query()
            ->find($dto->commentable_id)
            ->comments()
            ->create(array_merge(['user_id' => $user->id], $dto->toArray()));
    }
}
