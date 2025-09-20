<?php

// app/Repositories/V1/Task/TaskRepository.php

namespace App\Repositories\V1\Task;

use App\Models\Task;

class TaskRepository
{
    /**
     * Get all tasks
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return Task::with(['sprints', 'project', 'status', 'assignee', 'assigner'])->get();
    }

    /**
     * Find a task by ID
     * 
     * @param int $id
     * @return \App\Models\Task
     */
    public function find($id)
    {
        return Task::with(['sprints', 'project', 'status', 'assignee', 'assigner'])->findOrFail($id);
    }

    /**
     * Create a new task record
     * 
     * @param array $data
     * @return \App\Models\Task
     */
    public function create(array $data)
    {
        // Extract sprint_ids before creating the task
        $sprintIds = null;
        if (isset($data['sprint_ids'])) {
            $sprintIds = $data['sprint_ids'];
            unset($data['sprint_ids']); // Remove from data array to avoid issues with mass assignment
        }
        
        $task = Task::create($data);
        
        // Attach sprints if provided
        if ($sprintIds && is_array($sprintIds)) {
            $task->sprints()->attach($sprintIds);
        }
        
        // Load relationships for the response
        return $task->load(['sprints', 'project', 'status', 'assignee', 'assigner']);
    }

    /**
     * Update a task record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Task
     */
    public function update($id, array $data)
    {
        // Extract sprint_ids before updating the task
        $sprintIds = null;
        if (isset($data['sprint_ids'])) {
            $sprintIds = $data['sprint_ids'];
            unset($data['sprint_ids']); // Remove from data array to avoid issues with mass assignment
        }
        
        $task = Task::findOrFail($id);
        $task->update($data);
        
        // Sync sprints if provided
        if ($sprintIds && is_array($sprintIds)) {
            $task->sprints()->sync($sprintIds);
        }
        
        // Load relationships for the response
        return $task->load(['sprints', 'project', 'status', 'assignee', 'assigner']);
    }

    /**
     * Delete task(s)
     * 
     * @param array $ids
     * @return int
     */
    public function delete(array $ids)
    {
        return Task::destroy($ids);
    }

    /**
     * Count total tasks
     * 
     * @return int
     */
    public function count()
    {
        return Task::count();
    }

    /**
     * Get all task IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return Task::pluck('id')->toArray();
    }

    /**
     * Get tasks by type
     * 
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByType($type)
    {
        return Task::with(['sprints', 'project', 'status', 'assignee', 'assigner'])
                 ->where('type', $type)
                 ->get();
    }

    /**
     * Get tasks by priority
     * 
     * @param string $priority
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByPriority($priority)
    {
        return Task::with(['sprints', 'project', 'status', 'assignee', 'assigner'])
                 ->where('priority', $priority)
                 ->get();
    }

    /**
     * Get tasks by sprint
     * 
     * @param int $sprintId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getBySprintId($sprintId)
    {
        return Task::with(['sprints', 'project', 'status', 'assignee', 'assigner'])
                 ->whereHas('sprints', function($query) use ($sprintId) {
                     $query->where('sprints.id', $sprintId);
                 })
                 ->get();
    }
    
    /**
     * Get tasks by assignee
     * 
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByAssigneeId($userId)
    {
        return Task::with(['sprints', 'project', 'status', 'assignee', 'assigner'])
                 ->where('assignee_id', $userId)
                 ->get();
    }
}
