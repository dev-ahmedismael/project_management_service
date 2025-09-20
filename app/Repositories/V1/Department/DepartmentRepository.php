<?php

// app/Repositories/V1/Department/DepartmentRepository.php

namespace App\Repositories\V1\Department;

use App\Models\Department;

class DepartmentRepository
{
    /**
     * Get all departments
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return Department::all();
    }
    
    /**
     * Get all departments with their projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return Department::with(['projects'])->get();
    }

    /**
     * Find a department by ID
     * 
     * @param int $id
     * @return \App\Models\Department
     */
    public function find($id)
    {
        return Department::findOrFail($id);
    }
    
    /**
     * Find a department with its projects by ID
     * 
     * @param int $id
     * @return \App\Models\Department
     */
    public function findWithProjects($id)
    {
        return Department::with(['projects'])->findOrFail($id);
    }

    /**
     * Create a new department record
     * 
     * @param array $data
     * @return \App\Models\Department
     */
    public function create(array $data)
    {
        return Department::create($data);
    }

    /**
     * Update a department record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Department
     */
    public function update($id, array $data)
    {
        $department = Department::findOrFail($id);
        $department->update($data);
        return $department;
    }

    /**
     * Delete department(s)
     * 
     * @param array $ids
     * @return int
     */
    public function delete(array $ids)
    {
        return Department::destroy($ids);
    }

    /**
     * Count total departments
     * 
     * @return int
     */
    public function count()
    {
        return Department::count();
    }

    /**
     * Get all department IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return Department::pluck('id')->toArray();
    }
    
    /**
     * Check if department has users
     * 
     * @param int $id
     * @return bool
     */
    public function hasUsers($id)
    {
        $department = Department::findOrFail($id);
        return $department->users()->exists();
    }
    
    /**
     * Check if any departments in the array have users
     * 
     * @param array $ids
     * @return array IDs of departments that have users
     */
    public function getDepartmentsWithUsers(array $ids)
    {
        return Department::whereIn('id', $ids)
            ->whereHas('users')
            ->pluck('id')
            ->toArray();
    }
}
