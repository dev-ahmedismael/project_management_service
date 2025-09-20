<?php

// app/Services/V1/Sprint/SprintService.php

namespace App\Services\V1\Sprint;

use App\Repositories\V1\Sprint\SprintRepository;

class SprintService
{
    protected $repo;

    public function __construct(SprintRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all sprints
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repo->all();
    }
    
    /**
     * Get all sprints with their tasks
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithTasks()
    {
        return $this->repo->getAllWithTasks();
    }

    /**
     * Get a specific sprint
     * 
     * @param int $id
     * @return \App\Models\Sprint
     */
    public function show($id)
    {
        return $this->repo->find($id);
    }
    
    /**
     * Get a specific sprint with its tasks
     * 
     * @param int $id
     * @return \App\Models\Sprint
     */
    public function showWithTasks($id)
    {
        return $this->repo->findWithTasks($id);
    }

    /**
     * Store a new sprint record
     * 
     * @param array $data
     * @return \App\Models\Sprint
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    /**
     * Update a sprint record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Sprint
     */
    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete sprint(s)
     * 
     * @param array $ids
     * @return bool|int Returns false if deletion is not allowed, otherwise returns number of deleted records
     */
    public function destroy($ids)
    {
        // Check if we're trying to delete all sprints
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false; // Cannot delete all sprints
        }

        return $this->repo->delete($ids);
    }

    /**
     * Count total sprints
     * 
     * @return int
     */
    public function count()
    {
        return $this->repo->count();
    }

    /**
     * Get only active sprints
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActive()
    {
        return $this->repo->getActive();
    }
}
