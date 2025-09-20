<?php

// app/Services/V1/Branch/BranchService.php

namespace App\Services\V1\Branch;

use App\Repositories\V1\Branch\BranchRepository;

class BranchService
{
    protected $repo;

    public function __construct(BranchRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all branches
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repo->all();
    }
    
    /**
     * Get all branches with their projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return $this->repo->getAllWithProjects();
    }

    /**
     * Get all active branches
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActive()
    {
        return $this->repo->active();
    }

    /**
     * Get a specific branch
     * 
     * @param int $id
     * @return \App\Models\Branch
     */
    public function show($id)
    {
        return $this->repo->find($id);
    }
    
    /**
     * Get a specific branch with its projects
     * 
     * @param int $id
     * @return \App\Models\Branch
     */
    public function showWithProjects($id)
    {
        return $this->repo->findWithProjects($id);
    }

    /**
     * Store a new branch record
     * 
     * @param array $data
     * @return \App\Models\Branch
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    /**
     * Update a branch record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Branch
     */
    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete branch(es)
     * 
     * @param array $ids
     * @return bool|int Returns false if deletion is not allowed, otherwise returns number of deleted records
     */
    public function destroy($ids)
    {
        // Check if we're trying to delete all branches
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false; // Cannot delete all branches
        }

        return $this->repo->delete($ids);
    }

    /**
     * Count total branches
     * 
     * @return int
     */
    public function count()
    {
        return $this->repo->count();
    }
}
