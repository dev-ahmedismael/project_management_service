<?php

namespace App\Http\Controllers\V1\Review;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Review\ReviewRequest;
use App\Http\Resources\V1\Review\ReviewResource;
use App\Services\V1\Review\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    protected $service;

    public function __construct(ReviewService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the reviews.
     */
    public function index()
    {
        $reviews = $this->service->getAll();
        return apiSuccessResponse(ReviewResource::collection($reviews), trans('user.review_index_success'));
    }

    /**
     * Store a newly created review in storage.
     */
    public function store(ReviewRequest $request)
    {
        $review = $this->service->store($request->validated());
        return apiSuccessResponse(new ReviewResource($review), trans('user.review_store_success'), 201);
    }

    /**
     * Display the specified review.
     */
    public function show($id)
    {
        $review = $this->service->show($id);
        $review->load('user'); // Load the user relationship
        return apiSuccessResponse(new ReviewResource($review), trans('user.review_show_success'));
    }

    /**
     * Update the specified review in storage.
     */
    public function update(ReviewRequest $request, $id)
    {
        $review = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new ReviewResource($review), trans('user.review_update_success'));
    }

    /**
     * Remove the specified review from storage.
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
                'ids.*' => 'required|integer|exists:revives,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion
        $result = $this->service->destroy($ids);
        
        return apiSuccessResponse(null, trans('user.review_destroy_success'));
    }

    /**
     * Get reviews by model type and ID.
     */
    public function getByModel(Request $request)
    {
        $request->validate([
            'model_type' => 'required|string|max:255',
            'model_id' => 'required|integer|min:1'
        ]);
        
        $reviews = $this->service->getReviewsByModel($request->model_type, $request->model_id);
        return apiSuccessResponse(ReviewResource::collection($reviews), trans('user.review_model_success'));
    }

    /**
     * Get reviews by user ID.
     */
    public function getByUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);
        
        $reviews = $this->service->getReviewsByUser($request->user_id);
        return apiSuccessResponse(ReviewResource::collection($reviews), trans('user.review_user_success'));
    }
    
    /**
     * Get average rating for a specific model.
     */
    public function getAverageRating(Request $request)
    {
        $request->validate([
            'model_type' => 'required|string|max:255',
            'model_id' => 'required|integer|min:1'
        ]);
        
        $averageRating = $this->service->getAverageRating($request->model_type, $request->model_id);
        return apiSuccessResponse(['average_rating' => $averageRating], trans('user.review_average_success'));
    }
}
