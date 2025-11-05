<?php

declare(strict_types=1);

namespace App\Dto;

use Spatie\LaravelData\Data;

class CreateCommentDto extends Data
{
    public function __construct(
        public string $comment,
        public int $commentable_id,
        public string $commentable_type,
        public ?int $parent_id,
    ) {
    }
}
