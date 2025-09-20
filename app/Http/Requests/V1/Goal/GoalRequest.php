<?php

// app/Http/Requests/V1/Goal/GoalRequest.php

namespace App\Http\Requests\V1\Goal;

use Illuminate\Foundation\Http\FormRequest;

class GoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|array',
            'description' => 'required|array',
           
        ];
    }
}
