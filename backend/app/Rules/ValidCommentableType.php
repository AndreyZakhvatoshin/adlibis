<?php

namespace App\Rules;

use App\Enums\CommentableType;
use Illuminate\Contracts\Validation\Rule;

class ValidCommentableType implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $validTypes = CommentableType::values();
        return in_array($value, $validTypes);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        $validTypes = implode(', ', CommentableType::values());
        return "The :attribute must be one of the following types: {$validTypes}.";
    }
}