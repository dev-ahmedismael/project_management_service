<?php

// app/Repositories/V1/Branch/BranchRepository.php

namespace App\Repositories\V1\Branch;

use App\Models\Branch;

class BranchRepository
{
    /**
     * Get all branches
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return Branch::all();
    }
    
    /**
     * Get all branches with their projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return Branch::with(['projects'])->get();
    }

    /**
     * Get all active branches
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function active()
    {
        return Branch::where('status', 'active')->get();
    }

    /**
     * Find a branch by ID
     * 
     * @param int $id
     * @return \App\Models\Branch
     */
    public function find($id)
    {
        return Branch::findOrFail($id);
    }
    
    /**
     * Find a branch with its projects by ID
     * 
     * @param int $id
     * @return \App\Models\Branch
     */
    public function findWithProjects($id)
    {
        return Branch::with(['projects'])->findOrFail($id);
    }

    /**
     * Create a new branch record
     * 
     * @param array $data
     * @return \App\Models\Branch
     */
    public function create(array $data)
    {
        return Branch::create($data);
    }

    /**
     * Update a branch record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Branch
     */
    public function update($id, array $data)
    {
        $branch = Branch::findOrFail($id);
        $branch->update($data);
        return $branch;
    }

    /**
     * Delete branch(es)
     * 
     * @param array $ids
     * @return int
     */
    public function delete(array $ids)
    {
        return Branch::destroy($ids);
    }

    /**
     * Count total branches
     * 
     * @return int
     */
    public function count()
    {
        return Branch::count();
    }

    /**
     * Get all branch IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return Branch::pluck('id')->toArray();
    }
}
