<?php

namespace App\Http\Resources\V1\Project;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\Sprint\SprintResource;
use App\Http\Resources\V1\Task\TaskResource;

class ProjectWithSprintsAndTasksResource extends JsonResource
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
            'key' => $this->key,
            'description' => $this->description,
            'owner_id' => $this->owner_id,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'estimated_datetime' => $this->estimated_datetime,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'sprints' => $this->whenLoaded('sprints', function() {
                return $this->sprints->map(function($sprint) {
                    return [
                        'id' => $sprint->id,
                        'name' => $sprint->name,
                        'start_date' => $sprint->start_date,
                        'end_date' => $sprint->end_date,
                        'status' => $sprint->status,
                        'tasks' => isset($sprint->tasks) ? $sprint->tasks->map(function($task) {
                            return [
                                'id' => $task->id,
                                'title' => $task->title,
                                'description' => $task->description,
                                'type' => $task->type,
                                'priority' => $task->priority,
                                'status' => $task->status,
                                'assignee_id' => $task->assignee_id,
                                'due_date' => $task->due_date
                            ];
                        }) : []
                    ];
                });
            }),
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
                        'due_date' => $task->due_date
                    ];
                });
            })
        ];
    }
}
