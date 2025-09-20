<?php

// app/Repositories/V1/Goal/GoalRepository.php

namespace App\Repositories\V1\Goal;

use App\Models\Goal;

class GoalRepository
{
    public function all()
    {
        return Goal::all();
    }
    
    /**
     * Get all goals with their related projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return Goal::with('projects')->get();
    }

    public function find($id)
    {
        return Goal::findOrFail($id);
    }

    public function create(array $data)
    {
        return Goal::create($data);
    }

    public function update($id, array $data)
    {
        $goal = Goal::findOrFail($id);
        $goal->update($data);
        return $goal;
    }

    public function delete(array $ids)
    {
        return Goal::destroy($ids);
    }

    public function count()
    {
        return Goal::count();
    }

    public function getAllIds()
    {
        return Goal::pluck('id')->toArray();
    }
}
