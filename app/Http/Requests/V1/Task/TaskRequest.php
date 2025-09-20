<?php

// app/Http/Requests/V1/Task/TaskRequest.php

namespace App\Http\Requests\V1\Task;

use App\Enums\Tasks\TaskPriorityEnum;
use App\Enums\Tasks\TaskTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class TaskRequest extends FormRequest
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
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'assigned_by' => 'nullable|exists:users,id',
            'start_datetime' => 'nullable|date',
            'end_datetime' => 'nullable|date|after_or_equal:start_datetime',
            'priority' => ['nullable', new Enum(TaskPriorityEnum::class)],
            'sprint_ids' => 'nullable|array',
            'sprint_ids.*' => 'nullable|exists:sprints,id',
        ];
        
        // Only require these fields for creation, not for updates
        if ($this->isMethod('POST')) {
            $rules['project_id'] = 'required|exists:projects,id';
            $rules['status_id'] = 'required|exists:statuses,id';
            $rules['type'] = ['required', new Enum(TaskTypeEnum::class)];
            $rules['priority'] = ['required', new Enum(TaskPriorityEnum::class)];
        } else {
            $rules['project_id'] = 'nullable|exists:projects,id';
            $rules['status_id'] = 'nullable|exists:statuses,id';
            $rules['type'] = ['nullable', new Enum(TaskTypeEnum::class)];
        }
        
        return $rules;
    }
}
