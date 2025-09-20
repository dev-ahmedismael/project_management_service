<?php

// app/Http/Requests/V1/Branch/BranchRequest.php

namespace App\Http\Requests\V1\Branch;

use Illuminate\Foundation\Http\FormRequest;

class BranchRequest extends FormRequest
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
            'manager_id' => 'nullable|exists:users,id',
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|array',
            'name.en' => 'required|string|max:255',
            'name.ar' => 'required|string|max:255',
            'code' => 'required|string|max:45',
            'building_number' => 'nullable|integer',
            'street' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:45',
            'lat' => 'nullable|string|max:255',
            'long' => 'nullable|string|max:255',
            'dimensions' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
            'users_id' => 'nullable|exists:users,id',
        ];
    }
}
