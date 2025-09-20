<?php

namespace App\Http\Resources\V1\Department;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentWithProjectsResource extends JsonResource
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
            'management_id' => $this->management_id,
            'manager_id' => $this->manager_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'projects' => $this->whenLoaded('projects', function() {
                return $this->projects->map(function($project) {
                    return [
                        'id' => $project->id,
                        'name' => $project->name,
                        'key' => $project->key,
                        'description' => $project->description,
                        'status' => $project->status
                    ];
                });
            })
        ];
    }
}
