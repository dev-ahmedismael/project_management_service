<?php

// app/Services/V1/Project/ProjectService.php

namespace App\Services\V1\Project;

use App\Repositories\V1\Project\ProjectRepository;

class ProjectService
{
    protected $repo;

    public function __construct(ProjectRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repo->all();
    }
    
    /**
     * Get all projects with their sprints and tasks
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithSprintsAndTasks()
    {
        return $this->repo->getAllWithSprintsAndTasks();
    }
    
    /**
     * Get all projects with their sprints only
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithSprints()
    {
        return $this->repo->getAllWithSprints();
    }

    /**
     * Get a specific project
     * 
     * @param int $id
     * @return \App\Models\Project
     */
    public function show($id)
    {
        return $this->repo->find($id);
    }
    
    /**
     * Get a specific project with its sprints and tasks
     * 
     * @param int $id
     * @return \App\Models\Project
     */
    public function showWithSprintsAndTasks($id)
    {
        return $this->repo->findWithSprintsAndTasks($id);
    }
    
    /**
     * Get a specific project with its sprints only
     * 
     * @param int $id
     * @return \App\Models\Project
     */
    public function showWithSprints($id)
    {
        return $this->repo->findWithSprints($id);
    }

    /**
     * Store a new project record
     * 
     * @param array $data
     * @return \App\Models\Project
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    /**
     * Update a project record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Project
     */
    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete project(s)
     * 
     * @param array $ids
     * @return bool|int Returns false if deletion is not allowed, otherwise returns number of deleted records
     */
    public function destroy($ids)
    {
        // Check if we're trying to delete all projects
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false; // Cannot delete all projects
        }

        return $this->repo->delete($ids);
    }

    /**
     * Count total projects
     * 
     * @return int
     */
    public function count()
    {
        return $this->repo->count();
    }
    
    /**
     * Get all projects related to all goals
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllProjectsWithGoals()
    {
        return $this->repo->getAllProjectsWithGoals();
    }
    
    /**
     * Get projects by goal ID
     * 
     * @param int $goalId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByGoalId($goalId)
    {
        return $this->repo->getByGoalId($goalId);
    }
}
