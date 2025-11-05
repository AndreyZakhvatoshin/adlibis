<?php

namespace App\Rules;

use App\Enums\CommentableType;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ValidCommentableId implements Rule
{
    protected string $commentableType;

    public function __construct(string $commentableType)
    {
        $this->commentableType = $commentableType;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!is_numeric($value)) {
            return false;
        }

        $tableMap = [
            CommentableType::NEWS->value => 'news',
            CommentableType::VIDEO_POST->value => 'video_posts',
        ];

        if (!isset($tableMap[$this->commentableType])) {
            return false;
        }

        $tableName = $tableMap[$this->commentableType];

        if (!Schema::hasTable($tableName)) {
            return false;
        }

        return DB::table($tableName)->where('id', $value)->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return "The :attribute недоступна для комментариев.";
    }
}
