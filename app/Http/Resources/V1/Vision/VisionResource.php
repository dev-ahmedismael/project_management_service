<?php

// app/Http/Resources/V1/Vision/VisionResource.php

namespace App\Http\Resources\V1\Vision;

use Illuminate\Http\Resources\Json\JsonResource;

class VisionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
