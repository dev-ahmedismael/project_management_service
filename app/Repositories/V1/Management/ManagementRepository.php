<?php

// app/Repositories/V1/Management/ManagementRepository.php

namespace App\Repositories\V1\Management;

use App\Models\Management;

class ManagementRepository
{
    public function all()
    {
        return Management::with([
            'departments',
            'projects',
            'departments.projects'
        ])->get();
    }

    public function find($id)
    {
        return Management::findOrFail($id);
    }
    
    /**
     * Find a management with all relationships
     * 
     * @param int $id
     * @return \App\Models\Management
     */
    public function findWithRelations($id)
    {
        return Management::with([
            'departments',
            'projects',
            'departments.projects'
        ])->findOrFail($id);
    }
    
    /**
     * Find a management with only departments
     * 
     * @param int $id
     * @return \App\Models\Management
     */
    public function findWithDepartments($id)
    {
        return Management::with(['departments'])->findOrFail($id);
    }
    
    /**
     * Find a management with only projects
     * 
     * @param int $id
     * @return \App\Models\Management
     */
    public function findWithProjects($id)
    {
        return Management::with(['projects'])->findOrFail($id);
    }

    /**
     * Create a new management record
     * 
     * @param array $data
     * @return \App\Models\Management
     */
    public function create(array $data)
    {
        return Management::create($data);
    }

    public function update($id, array $data)
    {
        $management = Management::findOrFail($id);
        $management->update($data);
        return $management;
    }

    public function delete(array $ids)
    {
        return Management::destroy($ids);
    }

    public function count()
    {
        return Management::count();
    }
    
    /**
     * Get all managements with their relationships
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithRelations()
    {
        return Management::with([
            'departments',
            'projects',
            'departments.projects'
        ])->get();
    }
    
    /**
     * Get all managements with only departments
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithDepartments()
    {
        return Management::with(['departments'])->get();
    }
    
    /**
     * Get all managements with only direct projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return Management::with(['projects'])->get();
    }

    public function getAllIds()
    {
        return Management::pluck('id')->toArray();
    }
}
