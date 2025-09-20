<?php

namespace App\Http\Controllers\V1\ActivityLog;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\ActivityLog\ActivityLogRequest;
use App\Http\Resources\V1\ActivityLog\ActivityLogResource;
use App\Services\V1\ActivityLog\ActivityLogService;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    protected $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the activity logs.
     */
    public function index()
    {
        $activityLogs = $this->service->getAll();
        return apiSuccessResponse(ActivityLogResource::collection($activityLogs), trans('user.activity_log_index_success'));
    }

    /**
     * Store a newly created activity log in storage.
     */
    public function store(ActivityLogRequest $request)
    {
        $activityLog = $this->service->store($request->validated());
        return apiSuccessResponse(new ActivityLogResource($activityLog), trans('user.activity_log_store_success'), 201);
    }

    /**
     * Display the specified activity log.
     */
    public function show($id)
    {
        $activityLog = $this->service->show($id);
        $activityLog->load('user'); // Load the user relationship
        return apiSuccessResponse(new ActivityLogResource($activityLog), trans('user.activity_log_show_success'));
    }

    /**
     * Update the specified activity log in storage.
     */
    public function update(ActivityLogRequest $request, $id)
    {
        $activityLog = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new ActivityLogResource($activityLog), trans('user.activity_log_update_success'));
    }

    /**
     * Remove the specified activity log from storage.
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
                'ids.*' => 'required|integer|exists:activity_logs,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion
        $result = $this->service->destroy($ids);
        
        return apiSuccessResponse(null, trans('user.activity_log_destroy_success'));
    }

    /**
     * Get activity logs by model type and ID.
     */
    public function getByModel(Request $request)
    {
        $request->validate([
            'model_type' => 'required|string|max:45',
            'model_id' => 'required|integer|min:1'
        ]);
        
        $activityLogs = $this->service->getLogsByModel($request->model_type, $request->model_id);
        return apiSuccessResponse(ActivityLogResource::collection($activityLogs), trans('user.activity_log_model_success'));
    }

    /**
     * Get activity logs by user ID.
     */
    public function getByUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);
        
        $activityLogs = $this->service->getLogsByUser($request->user_id);
        return apiSuccessResponse(ActivityLogResource::collection($activityLogs), trans('user.activity_log_user_success'));
    }
    
    /**
     * Get activity logs by action type.
     */
    public function getByAction(Request $request)
    {
        $request->validate([
            'action' => 'required|string'
        ]);
        
        $activityLogs = $this->service->getLogsByAction($request->action);
        return apiSuccessResponse(ActivityLogResource::collection($activityLogs), trans('user.activity_log_action_success'));
    }
    
    /**
     * Log an activity.
     */
    public function logActivity(Request $request)
    {
        $request->validate([
            'model_type' => 'required|string|max:45',
            'model_id' => 'required|integer|min:1',
            'action' => 'required|array',
            'action.type' => 'required|string',
            'old_value' => 'nullable|string',
            'new_value' => 'nullable|string',
            'description' => 'required|array',
            'user_id' => 'nullable|integer|exists:users,id'
        ]);
        
        $activityLog = $this->service->logActivity(
            $request->model_type,
            $request->model_id,
            $request->action,
            $request->old_value,
            $request->new_value,
            $request->description,
            $request->user_id
        );
        
        return apiSuccessResponse(new ActivityLogResource($activityLog), trans('user.activity_log_create_success'), 201);
    }
}
