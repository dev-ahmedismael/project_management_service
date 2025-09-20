<?php

// app/Repositories/V1/Project/ProjectRepository.php

namespace App\Repositories\V1\Project;

use App\Models\Project;

class ProjectRepository
{
    /**
     * Get all projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return Project::with('goals')->get();
    }
    
    /**
     * Get all projects with their sprints and tasks
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithSprintsAndTasks()
    {
        return Project::with([
            'sprints',
            'sprints.tasks',
            'tasks'
        ])->get();
    }
    
    /**
     * Get all projects with their sprints only
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithSprints()
    {
        return Project::with(['sprints'])->get();
    }

    /**
     * Find a project by ID
     * 
     * @param int $id
     * @return \App\Models\Project
     */
    public function find($id)
    {
        return Project::with('goals')->findOrFail($id);
    }
    
    /**
     * Find a project with its sprints and tasks by ID
     * 
     * @param int $id
     * @return \App\Models\Project
     */
    public function findWithSprintsAndTasks($id)
    {
        return Project::with([
            'sprints',
            'sprints.tasks',
            'tasks'
        ])->findOrFail($id);
    }
    
    /**
     * Find a project with its sprints only by ID
     * 
     * @param int $id
     * @return \App\Models\Project
     */
    public function findWithSprints($id)
    {
        return Project::with(['sprints'])->findOrFail($id);
    }

    /**
     * Create a new project record
     * 
     * @param array $data
     * @return \App\Models\Project
     */
    public function create(array $data)
    {
        $goalIds = $data['goal_ids'] ?? [];
        unset($data['goal_ids']);
        
        $project = Project::create($data);
        
        if (!empty($goalIds)) {
            $project->goals()->attach($goalIds);
        }
        
        return $project->load('goals');
    }

    /**
     * Update a project record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Project
     */
    public function update($id, array $data)
    {
        $project = Project::findOrFail($id);
        
        $goalIds = $data['goal_ids'] ?? null;
        unset($data['goal_ids']);
        
        $project->update($data);
        
        if ($goalIds !== null) {
            $project->goals()->sync($goalIds);
        }
        
        return $project->load('goals');
    }

    /**
     * Delete project(s)
     * 
     * @param array $ids
     * @return int
     */
    public function delete(array $ids)
    {
        return Project::destroy($ids);
    }

    /**
     * Count total projects
     * 
     * @return int
     */
    public function count()
    {
        return Project::count();
    }

    /**
     * Get all project IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return Project::pluck('id')->toArray();
    }
    
    /**
     * Get all projects related to all goals
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllProjectsWithGoals()
    {
        return Project::with('goals')->whereHas('goals')->get();
    }
    
    /**
     * Get projects by goal ID
     * 
     * @param int $goalId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByGoalId($goalId)
    {
        return Project::with('goals')->whereHas('goals', function($query) use ($goalId) {
            $query->where('goals.id', $goalId);
        })->get();
    }
}
