<?php

namespace App\Services\V1\Comment;

use App\Models\Comment;
use App\Repositories\V1\Comment\CommentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class CommentService
{
    protected $repository;

    public function __construct(CommentRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all comments with pagination.
     *
     * @return LengthAwarePaginator
     */
    public function getAll(): LengthAwarePaginator
    {
        return $this->repository->getAll();
    }

    /**
     * Get a specific comment by ID.
     *
     * @param int $id
     * @return Comment|null
     */
    public function show(int $id): ?Comment
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new comment.
     *
     * @param array $data
     * @return Comment
     */
    public function store(array $data): Comment
    {
        // Set the current user as author if not specified
        if (!isset($data['author'])) {
            $data['author'] = Auth::id();
        }
        
        return $this->repository->create($data);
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
        return $this->repository->update($id, $data);
    }

    /**
     * Delete comment(s) by ID(s).
     *
     * @param array $ids
     * @return bool
     * @throws \Exception If trying to delete all comments
     */
    public function destroy(array $ids): bool
    {
        // Prevent deletion of all comments if no IDs specified
        if (empty($ids)) {
            throw new \Exception('Cannot delete all comments. Please specify IDs.');
        }
        
        return $this->repository->delete($ids);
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
        return $this->repository->getCommentsByModel($modelType, $modelId);
    }

    /**
     * Get comments by author (user).
     *
     * @param int $userId
     * @return Collection
     */
    public function getCommentsByUser(int $userId): Collection
    {
        return $this->repository->getCommentsByUser($userId);
    }
}
