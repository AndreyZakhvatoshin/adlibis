<?php

namespace App\Http\Requests;

use App\Dto\UpdateCommentDto;
use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'comment' => 'required|string',
        ];
    }

    public function toData(): UpdateCommentDto
    {
        return UpdateCommentDto::from($this->validated());
    }
}
