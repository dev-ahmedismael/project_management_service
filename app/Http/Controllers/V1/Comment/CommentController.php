<?php

namespace App\Http\Controllers\V1\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Comment\CommentRequest;
use App\Http\Resources\V1\Comment\CommentResource;
use App\Services\V1\Comment\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the comments.
     */
    public function index()
    {
        $comments = $this->service->getAll();
        return apiSuccessResponse(CommentResource::collection($comments), trans('user.comment_index_success'));
    }

    /**
     * Store a newly created comment in storage.
     */
    public function store(CommentRequest $request)
    {
        $comment = $this->service->store($request->validated());
        return apiSuccessResponse(new CommentResource($comment), trans('user.comment_store_success'), 201);
    }

    /**
     * Display the specified comment.
     */
    public function show($id)
    {
        $comment = $this->service->show($id);
        $comment->load('user'); // Load the user relationship
        return apiSuccessResponse(new CommentResource($comment), trans('user.comment_show_success'));
    }

    /**
     * Update the specified comment in storage.
     */
    public function update(CommentRequest $request, $id)
    {
        $comment = $this->service->update($id, $request->validated());
        return apiSuccessResponse(new CommentResource($comment), trans('user.comment_update_success'));
    }

    /**
     * Remove the specified comment from storage.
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
                'ids.*' => 'required|integer|exists:comments,id'
            ]);
            
            $ids = $request->input('ids');
        }
        
        // Process deletion
        $result = $this->service->destroy($ids);
        
        return apiSuccessResponse(null, trans('user.comment_destroy_success'));
    }

    /**
     * Get comments by model type and ID.
     */
    public function getByModel(Request $request)
    {
        $request->validate([
            'model_type' => 'required|string|max:255',
            'model_id' => 'required|integer|min:1'
        ]);
        
        $comments = $this->service->getCommentsByModel($request->model_type, $request->model_id);
        return apiSuccessResponse(CommentResource::collection($comments), trans('user.comment_model_success'));
    }

    /**
     * Get comments by user ID.
     */
    public function getByUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);
        
        $comments = $this->service->getCommentsByUser($request->user_id);
        return apiSuccessResponse(CommentResource::collection($comments), trans('user.comment_user_success'));
    }
}
