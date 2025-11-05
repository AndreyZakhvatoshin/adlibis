<?php

namespace App\Enums;

use App\Models\Comment;
use App\Models\News;
use App\Models\VideoPost;

enum CommentableType: string
{
    case NEWS = 'news';
    case VIDEO_POST = 'video_post';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function modelClass(): string
    {
        return match ($this) {
            self::NEWS => \App\Models\News::class,
            self::VIDEO_POST => \App\Models\VideoPost::class,
        };
    }
}
