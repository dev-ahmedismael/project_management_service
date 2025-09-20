<?php

// app/Services/V1/Status/StatusService.php

namespace App\Services\V1\Status;

use App\Repositories\V1\Status\StatusRepository;

class StatusService
{
    protected $repo;

    public function __construct(StatusRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all statuses
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repo->all();
    }

    /**
     * Get a specific status
     * 
     * @param int $id
     * @return \App\Models\Status
     */
    public function show($id)
    {
        return $this->repo->find($id);
    }

    /**
     * Store a new status record
     * 
     * @param array $data
     * @return \App\Models\Status
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    /**
     * Update a status record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\Status
     */
    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete status(es)
     * 
     * @param array $ids
     * @return bool|int Returns false if deletion is not allowed, otherwise returns number of deleted records
     */
    public function destroy($ids)
    {
        // Check if we're trying to delete all statuses
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false; // Cannot delete all statuses
        }

        return $this->repo->delete($ids);
    }

    /**
     * Count total statuses
     * 
     * @return int
     */
    public function count()
    {
        return $this->repo->count();
    }
}
