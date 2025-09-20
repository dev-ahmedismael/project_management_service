<?php

// app/Http/Controllers/V1/Task/TaskController.php

namespace App\Http\Controllers\V1\Task;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Task\TaskRequest;
use App\Http\Resources\V1\Task\TaskResource;
use App\Services\V1\Task\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the tasks.
     */
    public function index()
    {
        $tasks = $this->service->getAll();
        return apiSuccessResponse(TaskResource::collection($tasks), trans('user.task_index_success'));
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(TaskRequest $request)
    {
        try {
            // Log the request data for debugging
            \Log::info('Task store request data:', $request->all());
            
            $validatedData = $request->validated();
            
            // Ensure sprint_ids is properly formatted
            if (isset($validatedData['sprint_ids'])) {
                if (is_string($validatedData['sprint_ids'])) {
                    // If it's a JSON string, decode it
                    if (json_decode($validatedData['sprint_ids']) !== null) {
                        $validatedData['sprint_ids'] = json_decode($validatedData['sprint_ids']);
                    } else {
                        // If it's a comma-separated string, convert to array
                        $validatedData['sprint_ids'] = explode(',', $validatedData['sprint_ids']);
                    }
                } elseif (!is_array($validatedData['sprint_ids'])) {
                    $validatedData['sprint_ids'] = [$validatedData['sprint_ids']];
                }
                
                // Make sure all values are integers
                $validatedData['sprint_ids'] = array_map('intval', $validatedData['sprint_ids']);
            }
            
            $task = $this->service->store($validatedData);
            
            // Log the created task
            \Log::info('Task created successfully:', ['task_id' => $task->id]);
            
            return apiSuccessResponse(new TaskResource($task), trans('user.task_store_success'), 201);
        } catch (\Exception $e) {
            \Log::error('Error creating task: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->validated()
            ]);
            
            return apiErrorResponse('Error creating task: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified task.
     */
    public function show($id)
    {
        $task = $this->service->show($id);
        // No need to load sprints as the repository now handles this
        return apiSuccessResponse(new TaskResource($task), trans('user.task_show_success'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(TaskRequest $request, $id)
    {
        try {
            // Log the request data for debugging
            \Log::info('Task update request data:', ['id' => $id, 'data' => $request->all()]);
            
            $validatedData = $request->validated();
            
            // Ensure sprint_ids is properly formatted
            if (isset($validatedData['sprint_ids'])) {
                if (is_string($validatedData['sprint_ids'])) {
                    // If it's a JSON string, decode it
                    if (json_decode($validatedData['sprint_ids']) !== null) {
                        $validatedData['sprint_ids'] = json_decode($validatedData['sprint_ids']);
                    } else {
                        // If it's a comma-separated string, convert to array
                        $validatedData['sprint_ids'] = explode(',', $validatedData['sprint_ids']);
                    }
                } elseif (!is_array($validatedData['sprint_ids'])) {
                    $validatedData['sprint_ids'] = [$validatedData['sprint_ids']];
                }
                
                // Make sure all values are integers
                $validatedData['sprint_ids'] = array_map('intval', $validatedData['sprint_ids']);
            }
            
            $task = $this->service->update($id, $validatedData);
            
            // Log the updated task
            \Log::info('Task updated successfully:', ['task_id' => $task->id]);
            
            return apiSuccessResponse(new TaskResource($task), trans('user.task_update_success'));
        } catch (\Exception $e) {
            \Log::error('Error updating task: ' . $e->getMessage(), [
                'exception' => $e,
                'task_id' => $id,
                'request_data' => $request->validated()
            ]);
            
            return apiErrorResponse('Error updating task: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified task from storage.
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
                'ids.*' => 'required|integer|exists:tasks,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            return apiErrorResponse('user.task_no_alternative', 422);
        }
        
        // Even if $result is void/null, we can still return success
        return apiSuccessResponse(null, 'user.task_destroy_success');
    }

    /**
     * Get tasks by type.
     */
    public function getByType(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:task,bug,story,epic'
        ]);
        
        $tasks = $this->service->getByType($request->type);
        return apiSuccessResponse(TaskResource::collection($tasks), trans('user.task_type_success'));
    }

    /**
     * Get tasks by priority.
     */
    public function getByPriority(Request $request)
    {
        $request->validate([
            'priority' => 'required|string|in:low,medium,high,critical'
        ]);
        
        $tasks = $this->service->getByPriority($request->priority);
        return apiSuccessResponse(TaskResource::collection($tasks), trans('user.task_priority_success'));
    }

    /**
     * Get tasks by sprint.
     */
    public function getBySprintId(Request $request)
    {
        $request->validate([
            'sprint_id' => 'required|integer|exists:sprints,id'
        ]);
        
        $tasks = $this->service->getBySprintId($request->sprint_id);
        return apiSuccessResponse(TaskResource::collection($tasks), trans('user.task_sprint_success'));
    }
    
    /**
     * Get tasks by assignee.
     */
    public function getByAssigneeId(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);
        
        $tasks = $this->service->getByAssigneeId($request->user_id);
        return apiSuccessResponse(TaskResource::collection($tasks), trans('user.task_assignee_success'));
    }
}
