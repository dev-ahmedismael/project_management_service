<?php

// app/Http/Resources/V1/Task/TaskResource.php

namespace App\Http\Resources\V1\Task;

use App\Http\Resources\V1\Sprint\SprintResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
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
            'project_id' => $this->project_id,
            'status_id' => $this->status_id,
            'assignee_id' => $this->assignee_id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'priority' => $this->priority,
            'assigned_by' => $this->assigned_by,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'sprints' => SprintResource::collection($this->whenLoaded('sprints')),
        ];
    }
}
