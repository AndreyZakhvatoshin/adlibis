<?php

namespace App\Http\Requests;

use App\Dto\CreateCommentDto;
use App\Rules\ValidCommentableId;
use App\Rules\ValidCommentableType;
use Illuminate\Foundation\Http\FormRequest;

class CreateCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Changed to true to allow the request
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'comment' => 'required|string',
            'commentable_type' => ['required', 'string', new ValidCommentableType],
            'commentable_id' => [
                'required', 
                'integer', 
                function ($attribute, $value, $fail) {
                    $commentableType = $this->input('commentable_type');
                    $validRule = new ValidCommentableId($commentableType);
                    if (!$validRule->passes($attribute, $value)) {
                        $fail($validRule->message());
                    }
                }
            ],
            'parent_id' => 'nullable|integer|exists:comments,id',
        ];
    }

    public function toData(): CreateCommentDto
    {
        return CreateCommentDto::from($this->validated());
    }
}
