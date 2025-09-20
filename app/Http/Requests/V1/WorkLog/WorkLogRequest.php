<?php

// app/Http/Requests/V1/WorkLog/WorkLogRequest.php

namespace App\Http\Requests\V1\WorkLog;

use Illuminate\Foundation\Http\FormRequest;

class WorkLogRequest extends FormRequest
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
            'task_id' => 'required|exists:tasks,id',
            'user_id' => 'required|exists:users,id',
            'timesprint' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ];
    }
}
