<?php

namespace App\Repositories\V1\ActivityLog;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityLogRepository
{
    protected $model;

    public function __construct(ActivityLog $model)
    {
        $this->model = $model;
    }

    /**
     * Get all activity logs with pagination.
     *
     * @return LengthAwarePaginator
     */
    public function getAll(): LengthAwarePaginator
    {
        return $this->model->with('user')->latest()->paginate(10);
    }

    /**
     * Get a specific activity log by ID.
     *
     * @param int $id
     * @return ActivityLog|null
     */
    public function find(int $id): ?ActivityLog
    {
        return $this->model->with('user')->find($id);
    }

    /**
     * Create a new activity log.
     *
     * @param array $data
     * @return ActivityLog
     */
    public function create(array $data): ActivityLog
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing activity log.
     *
     * @param int $id
     * @param array $data
     * @return ActivityLog|null
     */
    public function update(int $id, array $data): ?ActivityLog
    {
        $activityLog = $this->find($id);
        
        if ($activityLog) {
            $activityLog->update($data);
            return $activityLog->fresh();
        }
        
        return null;
    }

    /**
     * Delete activity log(s) by ID(s).
     *
     * @param array $ids
     * @return bool
     */
    public function delete(array $ids): bool
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    /**
     * Get activity logs for a specific model.
     *
     * @param string $modelType
     * @param int $modelId
     * @return Collection
     */
    public function getLogsByModel(string $modelType, int $modelId): Collection
    {
        return $this->model->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->with('user')
            ->latest()
            ->get();
    }

    /**
     * Get activity logs by user.
     *
     * @param int $userId
     * @return Collection
     */
    public function getLogsByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)
            ->with('user')
            ->latest()
            ->get();
    }
    
    /**
     * Get activity logs by action.
     *
     * @param string $action
     * @return Collection
     */
    public function getLogsByAction(string $action): Collection
    {
        return $this->model->whereJsonContains('action->type', $action)
            ->with('user')
            ->latest()
            ->get();
    }
}
