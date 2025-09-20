<?php

// app/Http/Controllers/V1/GoalController.php

namespace App\Http\Controllers\V1\Goal;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Goal\GoalRequest;
use App\Http\Resources\V1\Goal\GoalResource;
use App\Services\V1\Goal\GoalService;
use App\Services\V1\Project\ProjectService;
use App\Http\Resources\V1\Project\ProjectResource;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    protected $service;

    public function __construct(GoalService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return apiSuccessResponse(GoalResource::collection($this->service->getAll()), trans('user.goal_index_success'));
    }

    public function store(GoalRequest $request)
    {
        return apiSuccessResponse(new GoalResource($this->service->store($request->validated())), trans('user.goal_store_success'), 201);
    }

    public function show($id)
    {
        return apiSuccessResponse(new GoalResource($this->service->show($id)), trans('user.goal_show_success'));
    }

    public function update(GoalRequest $request, $id)
    {
        return apiSuccessResponse(new GoalResource($this->service->update($id, $request->validated())), trans('user.goal_update_success'));
    }

    public function destroy(Request $request, $id = null)
    {
        $ids = $id ? [$id] : $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|integer|exists:goals,id',
        ])['ids'];

        $result = $this->service->destroy($ids);

        if ($result === false) {
            return apiSuccessResponse(null, 'user.goal_no_alternative', 422);
        }

        return apiSuccessResponse(null, 'user.goal_destroy_success');
    }

    /**
     * Get all goals with their projects and all projects
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllGoalsAndProjects()
    {
        // Get all goals with their projects
        $goals = $this->service->getAllWithProjects();

        // Get all projects through the project service
        $projectService = app(ProjectService::class);
        $projects = $projectService->getAll();

        return apiSuccessResponse([
            'goals' => GoalResource::collection($goals),
            'projects' => ProjectResource::collection($projects)
        ], trans('user.goals_and_projects_success'));
    }
    
    /**
     * Get a specific goal with its related projects
     * 
     * @param int $id Goal ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function getGoalWithProjects($id)
    {
        // Get the goal with its projects
        $goal = $this->service->show($id);
        
        // Load the projects relationship
        $goal->load('projects');
        
        return apiSuccessResponse(
            new GoalResource($goal),
            trans('user.goal_with_projects_success')
        );
    }
}
