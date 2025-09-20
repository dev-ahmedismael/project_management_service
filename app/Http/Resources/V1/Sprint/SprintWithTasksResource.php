<?php

namespace App\Http\Resources\V1\Sprint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\Task\TaskResource;

class SprintWithTasksResource extends JsonResource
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
            'project_id' => $this->project_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'tasks' => $this->whenLoaded('tasks', function() {
                return $this->tasks->map(function($task) {
                    return [
                        'id' => $task->id,
                        'title' => $task->title,
                        'description' => $task->description,
                        'type' => $task->type,
                        'priority' => $task->priority,
                        'status' => $task->status,
                        'assignee_id' => $task->assignee_id,
                        'due_date' => $task->due_date,
                        'created_at' => $task->created_at,
                        'updated_at' => $task->updated_at
                    ];
                });
            })
        ];
    }
}
