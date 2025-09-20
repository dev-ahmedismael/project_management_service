<?php

// app/Services/V1/Department/DepartmentService.php

namespace App\Services\V1\Department;

use App\Repositories\V1\Department\DepartmentRepository;

class DepartmentService
{
    protected $repo;

    public function __construct(DepartmentRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all departments
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repo->all();
    }
    
    /**
     * Get all departments with their projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return $this->repo->getAllWithProjects();
    }

    /**
     * Get a specific department
     * 
     * @param int $id
     * @return \App\Models\Department
     */
    public function show($id)
    {
        return $this->repo->find($id);
    }
    
    /**
     * Get a specific department with its projects
     * 
     * @param int $id
     * @return \App\Models\Department
     */
    public function showWithProjects($id)
    {
        return $this->repo->findWithProjects($id);
    }

    /**
     * Store a new department record
     * 
     * @param array $data
     * @return \App\Models\Department
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    /**
     * Update a department record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Department
     */
    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete department(s)
     * 
     * @param array $ids
     * @return bool|int Returns false if deletion is not allowed, otherwise returns number of deleted records
     */
    public function destroy($ids)
    {
        // Check if any departments have users
        $departmentsWithUsers = $this->repo->getDepartmentsWithUsers($ids);
        
        if (!empty($departmentsWithUsers)) {
            return false; // Cannot delete departments with users
        }
        
        // Check if we're trying to delete all departments
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false; // Cannot delete all departments
        }

        return $this->repo->delete($ids);
    }

    /**
     * Count total departments
     * 
     * @return int
     */
    public function count()
    {
        return $this->repo->count();
    }
}
