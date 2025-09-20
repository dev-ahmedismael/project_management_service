<?php

// app/Services/V1/WorkLog/WorkLogService.php

namespace App\Services\V1\WorkLog;

use App\Repositories\V1\WorkLog\WorkLogRepository;

class WorkLogService
{
    protected $repo;

    public function __construct(WorkLogRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all work logs
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->repo->all();
    }

    /**
     * Get a specific work log
     * 
     * @param int $id
     * @return \App\Models\WorkLog
     */
    public function show($id)
    {
        return $this->repo->find($id);
    }

    /**
     * Store a new work log record
     * 
     * @param array $data
     * @return \App\Models\WorkLog
     */
    public function store($data)
    {
        return $this->repo->create($data);
    }

    /**
     * Update a work log record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\WorkLog
     */
    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    /**
     * Delete work log(s)
     * 
     * @param array $ids
     * @return bool|int Returns false if deletion is not allowed, otherwise returns number of deleted records
     */
    public function destroy($ids)
    {
        return $this->repo->delete($ids);
    }

    /**
     * Count total work logs
     * 
     * @return int
     */
    public function count()
    {
        return $this->repo->count();
    }

    /**
     * Get work logs by task ID
     * 
     * @param int $taskId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByTaskId($taskId)
    {
        return $this->repo->getByTaskId($taskId);
    }

    /**
     * Get work logs by user ID
     * 
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByUserId($userId)
    {
        return $this->repo->getByUserId($userId);
    }

    /**
     * Get total time spent on a task
     * 
     * @param int $taskId
     * @return int Total minutes spent
     */
    public function getTotalTimeByTaskId($taskId)
    {
        return $this->repo->getTotalTimeByTaskId($taskId);
    }

    /**
     * Get total time spent by a user
     * 
     * @param int $userId
     * @return int Total minutes spent
     */
    public function getTotalTimeByUserId($userId)
    {
        return $this->repo->getTotalTimeByUserId($userId);
    }
}
