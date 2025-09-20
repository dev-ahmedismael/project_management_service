<?php

// app/Http/Controllers/V1/Sprint/SprintController.php

namespace App\Http\Controllers\V1\Sprint;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Sprint\SprintRequest;
use App\Http\Resources\V1\Sprint\SprintResource;
use App\Http\Resources\V1\Sprint\SprintWithTasksResource;
use App\Services\V1\Sprint\SprintService;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    protected $service;

    public function __construct(SprintService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the sprints.
     */
    public function index()
    {
        $sprints = $this->service->getAll();
        return apiSuccessResponse(SprintResource::collection($sprints), trans('user.sprint_index_success'));
    }

    /**
     * Store a newly created sprint in storage.
     */
    public function store(SprintRequest $request)
    {
        $sprint = $this->service->store($request->validated());
        return apiSuccessResponse(new SprintResource($sprint), trans('user.sprint_store_success'), 201);
    }

    /**
     * Display the specified sprint.
     */
    public function show($id)
    {
        return apiSuccessResponse(new SprintResource($this->service->show($id)), trans('user.sprint_show_success'));
    }
    
    /**
     * Display a listing of the sprints with their tasks.
     */
    public function withTasks()
    {
        $sprints = $this->service->getAllWithTasks();
        return apiSuccessResponse(SprintWithTasksResource::collection($sprints), trans('user.sprint_index_success'));
    }
    
    /**
     * Display the specified sprint with its tasks.
     */
    public function showWithTasks($id)
    {
        $sprint = $this->service->showWithTasks($id);
        return apiSuccessResponse(new SprintWithTasksResource($sprint), trans('user.sprint_show_success'));
    }

    /**
     * Update the specified sprint in storage.
     */
    public function update(SprintRequest $request, $id)
    {
        $sprint = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new SprintResource($sprint), trans('user.sprint_update_success'));
    }

    /**
     * Remove the specified sprint from storage.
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
                'ids.*' => 'required|integer|exists:sprints,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            return apiErrorResponse('user.sprint_no_alternative', 422);
        }
        
        // Even if $result is void/null, we can still return success
        return apiSuccessResponse(null, 'user.sprint_destroy_success');
    }

    /**
     * Get only active sprints.
     */
    public function activeSprints()
    {
        $sprints = $this->service->getActive();
        return apiSuccessResponse(SprintResource::collection($sprints), trans('user.sprint_active_success'));
    }
}
