<?php

// app/Repositories/V1/Sprint/SprintRepository.php

namespace App\Repositories\V1\Sprint;

use App\Models\Sprint;

class SprintRepository
{
    /**
     * Get all sprints
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return Sprint::all();
    }
    
    /**
     * Get all sprints with their tasks
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithTasks()
    {
        return Sprint::with('tasks')->get();
    }

    /**
     * Find a sprint by ID
     * 
     * @param int $id
     * @return \App\Models\Sprint
     */
    public function find($id)
    {
        return Sprint::findOrFail($id);
    }
    
    /**
     * Find a sprint with its tasks by ID
     * 
     * @param int $id
     * @return \App\Models\Sprint
     */
    public function findWithTasks($id)
    {
        return Sprint::with('tasks')->findOrFail($id);
    }

    /**
     * Create a new sprint record
     * 
     * @param array $data
     * @return \App\Models\Sprint
     */
    public function create(array $data)
    {
        return Sprint::create($data);
    }

    /**
     * Update a sprint record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Sprint
     */
    public function update($id, array $data)
    {
        $sprint = Sprint::findOrFail($id);
        $sprint->update($data);
        return $sprint;
    }

    /**
     * Delete sprint(s)
     * 
     * @param array $ids
     * @return int
     */
    public function delete(array $ids)
    {
        return Sprint::destroy($ids);
    }

    /**
     * Count total sprints
     * 
     * @return int
     */
    public function count()
    {
        return Sprint::count();
    }

    /**
     * Get all sprint IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return Sprint::pluck('id')->toArray();
    }

    /**
     * Get only active sprints
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActive()
    {
        return Sprint::where('status', 'active')->get();
    }
}
