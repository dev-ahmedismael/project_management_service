<?php

// app/Http/Controllers/V1/Status/StatusController.php

namespace App\Http\Controllers\V1\Status;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Status\StatusRequest;
use App\Http\Resources\V1\Status\StatusResource;
use App\Services\V1\Status\StatusService;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    protected $service;

    public function __construct(StatusService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the statuses.
     */
    public function index()
    {
        $statuses = $this->service->getAll();
        return apiSuccessResponse(StatusResource::collection($statuses), trans('user.status_index_success'));
    }

    /**
     * Store a newly created status in storage.
     */
    public function store(StatusRequest $request)
    {
        $status = $this->service->store($request->validated());
        return apiSuccessResponse(new StatusResource($status), trans('user.status_store_success'), 201);
    }

    /**
     * Display the specified status.
     */
    public function show($id)
    {
        return apiSuccessResponse(new StatusResource($this->service->show($id)), trans('user.status_show_success'));
    }

    /**
     * Update the specified status in storage.
     */
    public function update(StatusRequest $request, $id)
    {
        $status = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new StatusResource($status), trans('user.status_update_success'));
    }

    /**
     * Remove the specified status from storage.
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
                'ids.*' => 'required|integer|exists:statuses,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            return apiErrorResponse('user.status_no_alternative', 422);
        }
        
        // Even if $result is void/null, we can still return success
        return apiSuccessResponse(null, 'user.status_destroy_success');
    }
}
