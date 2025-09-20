<?php

// app/Http/Controllers/V1/VisionController.php

namespace App\Http\Controllers\V1\Vision;


use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Vision\VisionRequest;
use App\Http\Resources\V1\Vision\VisionResource;
use App\Services\V1\Vision\VisionService;
use Illuminate\Http\Request;

class VisionController extends Controller
{
    protected $service;

    public function __construct(VisionService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $visions = $this->service->getAll();
        return apiSuccessResponse(VisionResource::collection($visions), trans('user.vision_index_success'));
    }

    public function store(VisionRequest $request)
    {
        $vision = $this->service->store($request->validated());
        return apiSuccessResponse(new VisionResource($vision), trans('user.vision_store_success'), 201);
    }

    public function show($id)
    {
        return apiSuccessResponse(new VisionResource($this->service->show($id)), trans('user.vision_show_success'));
    }

    public function update(VisionRequest $request, $id)
    {
        $vision = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new VisionResource($vision), trans('user.vision_update_success'));
    }

    /**
     * Delete one or multiple visions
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
                'ids.*' => 'required|integer|exists:visions,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion with validation in service
        $result = $this->service->destroy($ids);
        
        // If service validation fails
        if ($result === false) {
            return apiSuccessResponse(null, 'user.vision_no_alternative', 422);
        }
        
        return apiSuccessResponse(null, 'user.vision_destroy_success');
    }
}
