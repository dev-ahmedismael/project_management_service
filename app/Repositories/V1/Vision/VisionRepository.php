<?php

// app/Repositories/V1/Vision/VisionRepository.php

namespace App\Repositories\V1\Vision;

use App\Models\Vision;

class VisionRepository
{
    public function all()
    {
        return Vision::all();
    }

    public function find($id)
    {
        return Vision::findOrFail($id);
    }

    public function create(array $data)
    {
        return Vision::create($data);
    }

    public function update($id, array $data)
    {
        $vision = Vision::findOrFail($id);
        $vision->update($data);
        return $vision;
    }

    public function delete($ids)
    {
        return Vision::destroy($ids);
    }
    
    public function count()
    {
        return Vision::count();
    }
    
    /**
     * Get all vision IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return Vision::pluck('id')->toArray();
    }
}
