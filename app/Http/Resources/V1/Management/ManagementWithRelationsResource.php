<?php

namespace App\Http\Resources\V1\Management;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManagementWithRelationsResource extends JsonResource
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
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'departments' => $this->whenLoaded('departments', function() {
                return $this->departments->map(function($department) {
                    return [
                        'id' => $department->id,
                        'name' => $department->name,
                        'management_id' => $department->management_id,
                        'manager_id' => $department->manager_id,
                        'projects' => $department->projects ? $department->projects->map(function($project) {
                            return [
                                'id' => $project->id,
                                'name' => $project->name,
                                'key' => $project->key,
                                'description' => $project->description,
                                'status' => $project->status
                            ];
                        }) : []
                    ];
                });
            }),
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
