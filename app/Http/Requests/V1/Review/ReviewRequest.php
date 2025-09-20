<?php

namespace App\Http\Requests\V1\Review;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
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
            'rating' => 'required|in:1,2,3,4,5',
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
            'rating.required' => trans('user.review_required'),
            'rating.in' => trans('user.review_invalid'),
            'model_type.required' => trans('user.model_type_required'),
            'model_id.required' => trans('user.model_id_required'),
            'author.exists' => trans('user.author_not_exists'),
        ];
    }
}
