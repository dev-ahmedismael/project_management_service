<?php

// app/Http/Controllers/V1/Management/ManagementController.php

namespace App\Http\Controllers\V1\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Management\ManagementRequest;
use App\Http\Resources\V1\Management\ManagementResource;
use App\Http\Resources\V1\Management\ManagementWithRelationsResource;
use App\Http\Resources\V1\Management\ManagementWithDepartmentsResource;
use App\Http\Resources\V1\Management\ManagementWithProjectsResource;
use App\Services\V1\Management\ManagementService;
use Illuminate\Http\Request;

class ManagementController extends Controller
{
    protected $service;

    public function __construct(ManagementService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $managements = $this->service->getAll();
        return apiSuccessResponse(ManagementResource::collection($managements), trans('user.management_index_success'));
    }

    public function store(ManagementRequest $request)
    {
        $management = $this->service->store($request->validated());
        return apiSuccessResponse(new ManagementResource($management), trans('user.management_store_success'), 201);
    }

    public function show($id)
    {
        return apiSuccessResponse(new ManagementResource($this->service->show($id)), trans('user.management_show_success'));
    }

    public function update(ManagementRequest $request, $id)
    {
        $management = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new ManagementResource($management), trans('user.management_update_success'));
    }
    
    /**
     * Get all managements with their relationships (departments and projects)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function withRelations()
    {
        $managements = $this->service->getAllWithRelations();
        return apiSuccessResponse(ManagementWithRelationsResource::collection($managements), trans('user.management_index_success'));
    }
    
    /**
     * Get all managements with only departments
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function withDepartments()
    {
        $managements = $this->service->getAllWithDepartments();
        return apiSuccessResponse(ManagementWithDepartmentsResource::collection($managements), trans('user.management_index_success'));
    }
    
    /**
     * Get all managements with only direct projects
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function withProjects()
    {
        $managements = $this->service->getAllWithProjects();
        return apiSuccessResponse(ManagementWithProjectsResource::collection($managements), trans('user.management_index_success'));
    }
    
    /**
     * Get a single management with all relationships by ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function showWithRelations($id)
    {
        $management = $this->service->showWithRelations($id);
        return apiSuccessResponse(new ManagementWithRelationsResource($management), trans('user.management_show_success'));
    }
    
    /**
     * Get a single management with only departments by ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function showWithDepartments($id)
    {
        $management = $this->service->showWithDepartments($id);
        return apiSuccessResponse(new ManagementWithDepartmentsResource($management), trans('user.management_show_success'));
    }
    
    /**
     * Get a single management with only projects by ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function showWithProjects($id)
    {
        $management = $this->service->showWithProjects($id);
        return apiSuccessResponse(new ManagementWithProjectsResource($management), trans('user.management_show_success'));
    }

    /**
     * Delete one or multiple managements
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
                'ids.*' => 'required|integer|exists:managements,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            return apiSuccessResponse(null, 'user.management_no_alternative', 422);
        }
        
        // Even if $result is void/null, we can still return success
        return apiSuccessResponse(null, 'user.management_destroy_success');
    }
}
