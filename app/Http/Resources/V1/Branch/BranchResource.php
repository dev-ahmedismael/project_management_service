<?php

// app/Http/Resources/V1/Branch/BranchResource.php

namespace App\Http\Resources\V1\Branch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'manager_id' => $this->manager_id,
            'country_id' => $this->country_id,
            'name' => $this->name,
            'code' => $this->code,
            'building_number' => $this->building_number,
            'street' => $this->street,
            'district' => $this->district,
            'city' => $this->city,
            'postal_code' => $this->postal_code,
            'lat' => $this->lat,
            'long' => $this->long,
            'dimensions' => $this->dimensions,
            'status' => $this->status,
            'users_id' => $this->users_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
