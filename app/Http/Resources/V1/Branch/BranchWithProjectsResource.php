<?php

namespace App\Http\Resources\V1\Branch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchWithProjectsResource extends JsonResource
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
            'name' => $this->name,
            'manager_id' => $this->manager_id,
            'country_id' => $this->country_id,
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
            'projects' => $this->whenLoaded('projects', function() {
                return $this->projects->map(function($project) {
                    return [
                        'id' => $project->id,
                        'name' => $project->name,
                        'key' => $project->key,
                        'description' => $project->description,
                        'status' => $project->status,
                        'start_datetime' => $project->start_datetime,
                        'end_datetime' => $project->end_datetime
                    ];
                });
            })
        ];
    }
}
