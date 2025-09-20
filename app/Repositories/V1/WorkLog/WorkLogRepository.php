<?php

// app/Repositories/V1/WorkLog/WorkLogRepository.php

namespace App\Repositories\V1\WorkLog;

use App\Models\WorkLog;

class WorkLogRepository
{
    /**
     * Get all work logs
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return WorkLog::all();
    }

    /**
     * Find a work log by ID
     * 
     * @param int $id
     * @return \App\Models\WorkLog
     */
    public function find($id)
    {
        return WorkLog::findOrFail($id);
    }

    /**
     * Create a new work log record
     * 
     * @param array $data
     * @return \App\Models\WorkLog
     */
    public function create(array $data)
    {
        return WorkLog::create($data);
    }

    /**
     * Update a work log record
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\WorkLog
     */
    public function update($id, array $data)
    {
        $workLog = WorkLog::findOrFail($id);
        $workLog->update($data);
        return $workLog;
    }

    /**
     * Delete work log(s)
     * 
     * @param array $ids
     * @return int
     */
    public function delete(array $ids)
    {
        return WorkLog::destroy($ids);
    }

    /**
     * Count total work logs
     * 
     * @return int
     */
    public function count()
    {
        return WorkLog::count();
    }

    /**
     * Get all work log IDs
     * 
     * @return array
     */
    public function getAllIds()
    {
        return WorkLog::pluck('id')->toArray();
    }

    /**
     * Get work logs by task ID
     * 
     * @param int $taskId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByTaskId($taskId)
    {
        return WorkLog::where('task_id', $taskId)->get();
    }

    /**
     * Get work logs by user ID
     * 
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByUserId($userId)
    {
        return WorkLog::where('user_id', $userId)->get();
    }

    /**
     * Get total time spent on a task
     * 
     * @param int $taskId
     * @return int Total minutes spent
     */
    public function getTotalTimeByTaskId($taskId)
    {
        return WorkLog::where('task_id', $taskId)->sum('timesprint');
    }

    /**
     * Get total time spent by a user
     * 
     * @param int $userId
     * @return int Total minutes spent
     */
    public function getTotalTimeByUserId($userId)
    {
        return WorkLog::where('user_id', $userId)->sum('timesprint');
    }
}
