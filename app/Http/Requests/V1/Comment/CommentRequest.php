<?php

namespace App\Http\Requests\V1\Comment;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'comment' => 'required|string',
            'model_type' => 'required|string|max:255',
            'model_id' => 'required|integer|min:1',
        ];

        // Author is optional in the request because it can be set automatically to the current user
        if ($this->has('author')) {
            $rules['author'] = 'integer|exists:users,id';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'comment.required' => trans('user.comment_required'),
            'model_type.required' => trans('user.model_type_required'),
            'model_id.required' => trans('user.model_id_required'),
            'author.exists' => trans('user.author_not_exists'),
        ];
    }
}
