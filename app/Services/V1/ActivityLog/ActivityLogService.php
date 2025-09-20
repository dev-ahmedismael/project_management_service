<?php

namespace App\Services\V1\ActivityLog;

use App\Models\ActivityLog;
use App\Repositories\V1\ActivityLog\ActivityLogRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    protected $repository;

    public function __construct(ActivityLogRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all activity logs with pagination.
     *
     * @return LengthAwarePaginator
     */
    public function getAll(): LengthAwarePaginator
    {
        return $this->repository->getAll();
    }

    /**
     * Get a specific activity log by ID.
     *
     * @param int $id
     * @return ActivityLog|null
     */
    public function show(int $id): ?ActivityLog
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new activity log.
     *
     * @param array $data
     * @return ActivityLog
     */
    public function store(array $data): ActivityLog
    {
        // Set the current user as the user who performed the activity if not specified
        if (!isset($data['user_id'])) {
            $data['user_id'] = Auth::id();
        }
        
        return $this->repository->create($data);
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
        return $this->repository->update($id, $data);
    }

    /**
     * Delete activity log(s) by ID(s).
     *
     * @param array $ids
     * @return bool
     * @throws \Exception If trying to delete all activity logs
     */
    public function destroy(array $ids): bool
    {
        // Prevent deletion of all activity logs if no IDs specified
        if (empty($ids)) {
            throw new \Exception('Cannot delete all activity logs. Please specify IDs.');
        }
        
        return $this->repository->delete($ids);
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
        return $this->repository->getLogsByModel($modelType, $modelId);
    }

    /**
     * Get activity logs by user.
     *
     * @param int $userId
     * @return Collection
     */
    public function getLogsByUser(int $userId): Collection
    {
        return $this->repository->getLogsByUser($userId);
    }
    
    /**
     * Get activity logs by action.
     *
     * @param string $action
     * @return Collection
     */
    public function getLogsByAction(string $action): Collection
    {
        return $this->repository->getLogsByAction($action);
    }
    
    /**
     * Log an activity.
     *
     * @param string $modelType
     * @param int $modelId
     * @param array $action
     * @param string|null $oldValue
     * @param string|null $newValue
     * @param array $description
     * @param int|null $userId
     * @return ActivityLog
     */
    public function logActivity(
        string $modelType,
        int $modelId,
        array $action,
        ?string $oldValue = null,
        ?string $newValue = null,
        array $description = [],
        ?int $userId = null
    ): ActivityLog {
        $data = [
            'model_type' => $modelType,
            'model_id' => $modelId,
            'action' => $action,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'description' => $description,
            'user_id' => $userId ?? Auth::id(),
        ];
        
        return $this->store($data);
    }
}
