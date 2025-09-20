<?php

// app/Http/Controllers/V1/Department/DepartmentController.php

namespace App\Http\Controllers\V1\Department;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Department\DepartmentRequest;
use App\Http\Resources\V1\Department\DepartmentResource;
use App\Http\Resources\V1\Department\DepartmentWithProjectsResource;
use App\Services\V1\Department\DepartmentService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected $service;

    public function __construct(DepartmentService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the departments.
     */
    public function index()
    {
        $departments = $this->service->getAll();
        return apiSuccessResponse(DepartmentResource::collection($departments), trans('user.department_index_success'));
    }

    /**
     * Store a newly created department in storage.
     */
    public function store(DepartmentRequest $request)
    {
        $department = $this->service->store($request->validated());
        return apiSuccessResponse(new DepartmentResource($department), trans('user.department_store_success'), 201);
    }

    /**
     * Display the specified department.
     */
    public function show($id)
    {
        return apiSuccessResponse(new DepartmentResource($this->service->show($id)), trans('user.department_show_success'));
    }
    
    /**
     * Display a listing of the departments with their projects.
     */
    public function withProjects()
    {
        $departments = $this->service->getAllWithProjects();
        return apiSuccessResponse(DepartmentWithProjectsResource::collection($departments), trans('user.department_index_success'));
    }
    
    /**
     * Display the specified department with its projects.
     */
    public function showWithProjects($id)
    {
        $department = $this->service->showWithProjects($id);
        return apiSuccessResponse(new DepartmentWithProjectsResource($department), trans('user.department_show_success'));
    }

    /**
     * Update the specified department in storage.
     */
    public function update(DepartmentRequest $request, $id)
    {
        $department = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new DepartmentResource($department), trans('user.department_update_success'));
    }

    /**
     * Remove the specified department from storage.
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
                'ids.*' => 'required|integer|exists:departments,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            
            return apiErrorResponse('user.department_no_alternative', 422);
        }
        
        // Even if $result is void/null, we can still return success
        return apiSuccessResponse(null, 'user.department_destroy_success');
    }
}
