<?php

// app/Services/V1/Task/TaskService.php

namespace App\Services\V1\Task;

use App\Repositories\V1\Task\TaskRepository;

class TaskService
{
    protected $repo;

    public function __construct(TaskRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all tasks
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repo->all();
    }

    /**
     * Get a specific task
     * 
     * @param int $id
     * @return \App\Models\Task
     */
    public function show($id)
    {
        return $this->repo->find($id);
    }

    /**
     * Store a new task record
     * 
     * @param array $data
     * @return \App\Models\Task
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    /**
     * Update a task record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Task
     */
    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete task(s)
     * 
     * @param array $ids
     * @return bool|int Returns false if deletion is not allowed, otherwise returns number of deleted records
     */
    public function destroy($ids)
    {
        // Check if we're trying to delete all tasks
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false; // Cannot delete all tasks
        }

        return $this->repo->delete($ids);
    }

    /**
     * Count total tasks
     * 
     * @return int
     */
    public function count()
    {
        return $this->repo->count();
    }

    /**
     * Get tasks by type
     * 
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByType($type)
    {
        return $this->repo->getByType($type);
    }

    /**
     * Get tasks by priority
     * 
     * @param string $priority
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByPriority($priority)
    {
        return $this->repo->getByPriority($priority);
    }

    /**
     * Get tasks by sprint
     * 
     * @param int $sprintId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getBySprintId($sprintId)
    {
        return $this->repo->getBySprintId($sprintId);
    }
    
    /**
     * Get tasks by assignee
     * 
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByAssigneeId($userId)
    {
        return $this->repo->getByAssigneeId($userId);
    }
}
