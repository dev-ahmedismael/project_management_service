<?php

// app/Http/Controllers/V1/WorkLog/WorkLogController.php

namespace App\Http\Controllers\V1\WorkLog;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\WorkLog\WorkLogRequest;
use App\Http\Resources\V1\WorkLog\WorkLogResource;
use App\Services\V1\WorkLog\WorkLogService;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    protected $service;

    public function __construct(WorkLogService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the work logs.
     */
    public function index()
    {
        $workLogs = $this->service->getAll();
        return apiSuccessResponse(WorkLogResource::collection($workLogs), trans('user.work_log_index_success'));
    }

    /**
     * Store a newly created work log in storage.
     */
    public function store(WorkLogRequest $request)
    {
        $workLog = $this->service->store($request->validated());
        return apiSuccessResponse(new WorkLogResource($workLog), trans('user.work_log_store_success'), 201);
    }

    /**
     * Display the specified work log.
     */
    public function show($id)
    {
        $workLog = $this->service->show($id);
        $workLog->load(['task', 'user']); // Load related task and user
        return apiSuccessResponse(new WorkLogResource($workLog), trans('user.work_log_show_success'));
    }

    /**
     * Update the specified work log in storage.
     */
    public function update(WorkLogRequest $request, $id)
    {
        $workLog = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new WorkLogResource($workLog), trans('user.work_log_update_success'));
    }

    /**
     * Remove the specified work log from storage.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int|null  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id = null)
    {
        // Handle both single and batch deletion
        $ids = [];
        
        if ($id !== null) {
            // Single deletion via REST endpoint
            $ids = [$id];
        } else {
            // Batch deletion via POST with ids array
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'required|integer|exists:work_logs,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion
        $result = $this->service->destroy($ids);
        
        return apiSuccessResponse(null, trans('user.work_log_destroy_success'));
    }

    /**
     * Get work logs by task ID.
     */
    public function getByTaskId(Request $request)
    {
        $request->validate([
            'task_id' => 'required|integer|exists:tasks,id'
        ]);
        
        $workLogs = $this->service->getByTaskId($request->task_id);
        return apiSuccessResponse(WorkLogResource::collection($workLogs), trans('user.work_log_task_success'));
    }

    /**
     * Get work logs by user ID.
     */
    public function getByUserId(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);
        
        $workLogs = $this->service->getByUserId($request->user_id);
        return apiSuccessResponse(WorkLogResource::collection($workLogs), trans('user.work_log_user_success'));
    }

    /**
     * Get total time spent on a task.
     */
    public function getTotalTimeByTaskId(Request $request)
    {
        $request->validate([
            'task_id' => 'required|integer|exists:tasks,id'
        ]);
        
        $totalTime = $this->service->getTotalTimeByTaskId($request->task_id);
        return apiSuccessResponse(['total_time' => $totalTime], trans('user.work_log_task_time_success'));
    }

    /**
     * Get total time spent by a user.
     */
    public function getTotalTimeByUserId(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);
        
        $totalTime = $this->service->getTotalTimeByUserId($request->user_id);
        return apiSuccessResponse(['total_time' => $totalTime], trans('user.work_log_user_time_success'));
    }
}
