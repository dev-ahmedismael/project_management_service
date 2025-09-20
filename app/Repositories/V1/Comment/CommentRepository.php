<?php

namespace App\Repositories\V1\Comment;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentRepository
{
    protected $model;

    public function __construct(Comment $model)
    {
        $this->model = $model;
    }

    /**
     * Get all comments with pagination.
     *
     * @return LengthAwarePaginator
     */
    public function getAll(): LengthAwarePaginator
    {
        return $this->model->with('user')->paginate(10);
    }

    /**
     * Get a specific comment by ID.
     *
     * @param int $id
     * @return Comment|null
     */
    public function find(int $id): ?Comment
    {
        return $this->model->with('user')->find($id);
    }

    /**
     * Create a new comment.
     *
     * @param array $data
     * @return Comment
     */
    public function create(array $data): Comment
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing comment.
     *
     * @param int $id
     * @param array $data
     * @return Comment|null
     */
    public function update(int $id, array $data): ?Comment
    {
        $comment = $this->find($id);
        
        if ($comment) {
            $comment->update($data);
            return $comment->fresh();
        }
        
        return null;
    }

    /**
     * Delete comment(s) by ID(s).
     *
     * @param array $ids
     * @return bool
     */
    public function delete(array $ids): bool
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    /**
     * Get comments for a specific model.
     *
     * @param string $modelType
     * @param int $modelId
     * @return Collection
     */
    public function getCommentsByModel(string $modelType, int $modelId): Collection
    {
        return $this->model->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get comments by author (user).
     *
     * @param int $userId
     * @return Collection
     */
    public function getCommentsByUser(int $userId): Collection
    {
        return $this->model->where('author', $userId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
