<?php

// app/Repositories/V1/Status/StatusRepository.php

namespace App\Repositories\V1\Status;

use App\Models\Status;

class StatusRepository
{
    /**
     * Get all statuses
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return Status::all();
    }

    /**
     * Find a status by ID
     * 
     * @param int $id
     * @return \App\Models\Status
     */
    public function find($id)
    {
        return Status::findOrFail($id);
    }

    /**
     * Create a new status record
     * 
     * @param array $data
     * @return \App\Models\Status
     */
    public function create(array $data)
    {
        return Status::create($data);
    }

    /**
     * Update a status record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Status
     */
    public function update($id, array $data)
    {
        $status = Status::findOrFail($id);
        $status->update($data);
        return $status;
    }

    /**
     * Delete status(es)
     * 
     * @param array $ids
     * @return int
     */
    public function delete(array $ids)
    {
        return Status::destroy($ids);
    }

    /**
     * Count total statuses
     * 
     * @return int
     */
    public function count()
    {
        return Status::count();
    }

    /**
     * Get all status IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return Status::pluck('id')->toArray();
    }
}
