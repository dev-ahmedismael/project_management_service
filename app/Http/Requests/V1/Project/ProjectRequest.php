<?php

// app/Http/Requests/V1/Project/ProjectRequest.php

namespace App\Http\Requests\V1\Project;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|array',
            'name.en' => 'required|string|max:255',
            'name.ar' => 'required|string|max:255',
            'owner_id' => 'required|exists:users,id',
            'key' => 'required|string|max:45',
            'description' => 'required|array',
            'description.en' => 'required|string',
            'description.ar' => 'required|string',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after_or_equal:start_datetime',
            'estimated_datetime' => 'required|date|after_or_equal:start_datetime',
            'status' => 'required|in:pending,approved,in_progress,completed,canceled',
            'notes' => 'nullable|string',
        ];
    }
}
