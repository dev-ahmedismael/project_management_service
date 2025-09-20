<?php

// app/Services/V1/Management/ManagementService.php

namespace App\Services\V1\Management;

use App\Repositories\V1\Management\ManagementRepository;

class ManagementService
{
    protected $repo;

    public function __construct(ManagementRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll()
    {
        return $this->repo->all();
    }
    
    /**
     * Get all managements with their relationships
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithRelations()
    {
        return $this->repo->getAllWithRelations();
    }
    
    /**
     * Get all managements with only departments
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithDepartments()
    {
        return $this->repo->getAllWithDepartments();
    }
    
    /**
     * Get all managements with only direct projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return $this->repo->getAllWithProjects();
    }

    public function show($id)
    {
        return $this->repo->find($id);
    }
    
    /**
     * Get a management with all relationships by ID
     * 
     * @param int $id
     * @return \App\Models\Management
     */
    public function showWithRelations($id)
    {
        return $this->repo->findWithRelations($id);
    }
    
    /**
     * Get a management with only departments by ID
     * 
     * @param int $id
     * @return \App\Models\Management
     */
    public function showWithDepartments($id)
    {
        return $this->repo->findWithDepartments($id);
    }
    
    /**
     * Get a management with only projects by ID
     * 
     * @param int $id
     * @return \App\Models\Management
     */
    public function showWithProjects($id)
    {
        return $this->repo->findWithProjects($id);
    }

    /**
     * Store a new management record
     * 
     * @param array $data
     * @return \App\Models\Management
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    public function destroy($ids)
    {
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false;
        }

        return $this->repo->delete($ids);
    }

    public function count()
    {
        return $this->repo->count();
    }
}
