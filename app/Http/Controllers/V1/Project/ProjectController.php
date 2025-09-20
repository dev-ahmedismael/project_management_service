<?php

// app/Http/Controllers/V1/Project/ProjectController.php

namespace App\Http\Controllers\V1\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Project\ProjectRequest;
use App\Http\Resources\V1\Project\ProjectResource;
use App\Http\Resources\V1\Project\ProjectWithSprintsAndTasksResource;
use App\Http\Resources\V1\Project\ProjectWithSprintsResource;
use App\Services\V1\Project\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $service;

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the projects.
     */
    public function index()
    {
        $projects = $this->service->getAll();
        return apiSuccessResponse(ProjectResource::collection($projects), trans('user.project_index_success'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(ProjectRequest $request)
    {
        $project = $this->service->store($request->validated());
        return apiSuccessResponse(new ProjectResource($project), trans('user.project_store_success'), 201);
    }

    /**
     * Display the specified project.
     */
    public function show($id)
    {
        return apiSuccessResponse(new ProjectResource($this->service->show($id)), trans('user.project_show_success'));
    }
    
    /**
     * Display a listing of the projects with their sprints and tasks.
     */
    public function withSprintsAndTasks()
    {
        $projects = $this->service->getAllWithSprintsAndTasks();
        return apiSuccessResponse(ProjectWithSprintsAndTasksResource::collection($projects), trans('user.project_index_success'));
    }
    
    /**
     * Display the specified project with its sprints and tasks.
     */
    public function showWithSprintsAndTasks($id)
    {
        $project = $this->service->showWithSprintsAndTasks($id);
        return apiSuccessResponse(new ProjectWithSprintsAndTasksResource($project), trans('user.project_show_success'));
    }
    
    /**
     * Display a listing of the projects with their sprints only.
     */
    public function withSprints()
    {
        $projects = $this->service->getAllWithSprints();
        return apiSuccessResponse(ProjectWithSprintsResource::collection($projects), trans('user.project_index_success'));
    }
    
    /**
     * Display the specified project with its sprints only.
     */
    public function showWithSprints($id)
    {
        $project = $this->service->showWithSprints($id);
        return apiSuccessResponse(new ProjectWithSprintsResource($project), trans('user.project_show_success'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(ProjectRequest $request, $id)
    {
        $project = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new ProjectResource($project), trans('user.project_update_success'));
    }

    /**
     * Remove the specified project from storage.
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
                'ids.*' => 'required|integer|exists:projects,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            return apiErrorResponse('user.project_no_alternative', 422);
        }
        
        // Even if $result is void/null, we can still return success
        return apiSuccessResponse(null, 'user.project_destroy_success');
    }
    
    /**
     * Get all projects related to all goals
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllProjectsWithGoals()
    {
        $projects = $this->service->getAllProjectsWithGoals();
        return apiSuccessResponse(ProjectResource::collection($projects), trans('user.project_with_goals_success'));
    }
    
    /**
     * Get projects by goal ID
     * 
     * @param int $goalId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getByGoalId($goalId)
    {
        $projects = $this->service->getByGoalId($goalId);
        return apiSuccessResponse(ProjectResource::collection($projects), trans('user.project_by_goal_success'));
    }
}
