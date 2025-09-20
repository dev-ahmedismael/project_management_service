<?php

// app/Http/Resources/V1/Goal/GoalResource.php

namespace App\Http\Resources\V1\Goal;

use Illuminate\Http\Resources\Json\JsonResource;

class GoalResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'projects' => $this->whenLoaded('projects', function() {
                return $this->projects->map(function($project) {
                    return [
                        'id' => $project->id,
                        'name' => $project->name,
                        'key' => $project->key,
                        'description' => $project->description,
                        'status' => $project->status,
                    ];
                });
            }, []),
            'has_projects' => $this->whenLoaded('projects', function() {
                return $this->projects->count() > 0;
            }, false),
        ];
    }
}
