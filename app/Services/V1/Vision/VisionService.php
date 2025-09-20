<?php

// app/Services/V1/Vision/VisionService.php

namespace App\Services\V1\Vision;

use App\Repositories\V1\Vision\VisionRepository;

class VisionService
{
    protected $repo;

    public function __construct(VisionRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll()
    {
        return $this->repo->all();
    }

    public function show($id)
    {
        return $this->repo->find($id);
    }

    public function store($data)
    {
        return $this->repo->create($data);
    }

    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete visions by array of IDs
     * 
     * @param array $ids
     * @return array|bool Returns false if validation fails, otherwise returns deletion result
     */
    public function destroy($ids)
    {
        // Get total count of visions
        $totalVisions = $this->count();
        
        // Get IDs of all visions
        $allVisionIds = $this->repo->getAllIds();
        
        // Calculate which visions would remain after deletion
        $remainingIds = array_diff($allVisionIds, $ids);
        
        // Ensure at least one vision remains after deletion
        if (count($remainingIds) < 1) {
            return false;
        }
        
        return $this->repo->delete($ids);
    }
    
    public function count()
    {
        return $this->repo->count();
    }
}
