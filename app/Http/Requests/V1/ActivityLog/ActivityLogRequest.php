<?php

namespace App\Http\Requests\V1\ActivityLog;

use Illuminate\Foundation\Http\FormRequest;

class ActivityLogRequest extends FormRequest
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
            'model_type' => 'required|string|max:45',
            'model_id' => 'required|integer|min:1',
            'action' => 'required|array',
            'action.type' => 'required|string',
            'description' => 'required|array',
        ];

        // Optional fields
        if ($this->has('old_value')) {
            $rules['old_value'] = 'nullable|string';
        }

        if ($this->has('new_value')) {
            $rules['new_value'] = 'nullable|string';
        }

        // User ID is optional in the request because it can be set automatically to the current user
        if ($this->has('user_id')) {
            $rules['user_id'] = 'nullable|integer|exists:users,id';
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
            'model_type.required' => trans('user.model_type_required'),
            'model_id.required' => trans('user.model_id_required'),
            'action.required' => trans('user.action_required'),
            'action.type.required' => trans('user.action_type_required'),
            'description.required' => trans('user.description_required'),
            'user_id.exists' => trans('user.user_not_exists'),
        ];
    }
}
