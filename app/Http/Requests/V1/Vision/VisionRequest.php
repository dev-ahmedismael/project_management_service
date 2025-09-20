<?php

// app/Http/Requests/V1/Vision/VisionRequest.php

namespace App\Http\Requests\V1\Vision;

use Illuminate\Foundation\Http\FormRequest;

class VisionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'description' => 'required|array',
           
        ];
    }
}
