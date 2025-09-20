<?php

// app/Http/Controllers/V1/Branch/BranchController.php

namespace App\Http\Controllers\V1\Branch;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Branch\BranchRequest;
use App\Http\Resources\V1\Branch\BranchResource;
use App\Http\Resources\V1\Branch\BranchWithProjectsResource;
use App\Services\V1\Branch\BranchService;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    protected $service;

    public function __construct(BranchService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the branches.
     */
    public function index()
    {
        $branches = $this->service->getAll();
        return apiSuccessResponse(BranchResource::collection($branches), trans('user.branch_index_success'));
    }

    /**
     * Display a listing of active branches only.
     */
    public function activeBranch()
    {
        $branches = $this->service->getActive();
        return apiSuccessResponse(BranchResource::collection($branches), trans('user.branch_active_success'));
    }

    /**
     * Store a newly created branch in storage.
     */
    public function store(BranchRequest $request)
    {
        $branch = $this->service->store($request->validated());
        return apiSuccessResponse(new BranchResource($branch), trans('user.branch_store_success'), 201);
    }

    /**
     * Display the specified branch.
     */
    public function show($id)
    {
        return apiSuccessResponse(new BranchResource($this->service->show($id)), trans('user.branch_show_success'));
    }
    
    /**
     * Display a listing of the branches with their projects.
     */
    public function withProjects()
    {
        $branches = $this->service->getAllWithProjects();
        return apiSuccessResponse(BranchWithProjectsResource::collection($branches), trans('user.branch_index_success'));
    }
    
    /**
     * Display the specified branch with its projects.
     */
    public function showWithProjects($id)
    {
        $branch = $this->service->showWithProjects($id);
        return apiSuccessResponse(new BranchWithProjectsResource($branch), trans('user.branch_show_success'));
    }

    /**
     * Update the specified branch in storage.
     */
    public function update(BranchRequest $request, $id)
    {
        $branch = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new BranchResource($branch), trans('user.branch_update_success'));
    }

    /**
     * Remove the specified branch from storage.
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
                'ids.*' => 'required|integer|exists:branches,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            return apiErrorResponse('user.branch_no_alternative', 422);
        }
        
        // Even if $result is void/null, we can still return success
        return apiSuccessResponse(null, 'user.branch_destroy_success');
    }
}
