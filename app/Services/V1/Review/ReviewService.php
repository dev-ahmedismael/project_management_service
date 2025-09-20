<?php

namespace App\Services\V1\Review;

use App\Models\Review;
use App\Repositories\V1\Review\ReviewRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class ReviewService
{
    protected $repository;

    public function __construct(ReviewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all reviews with pagination.
     *
     * @return LengthAwarePaginator
     */
    public function getAll(): LengthAwarePaginator
    {
        return $this->repository->getAll();
    }

    /**
     * Get a specific review by ID.
     *
     * @param int $id
     * @return Review|null
     */
    public function show(int $id): ?Review
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new review.
     *
     * @param array $data
     * @return Review
     */
    public function store(array $data): Review
    {
        // Set the current user as author if not specified
        if (!isset($data['author'])) {
            $data['author'] = Auth::id();
        }
        
        return $this->repository->create($data);
    }

    /**
     * Update an existing review.
     *
     * @param int $id
     * @param array $data
     * @return Review|null
     */
    public function update(int $id, array $data): ?Review
    {
        return $this->repository->update($id, $data);
    }

    /**
     * Delete review(s) by ID(s).
     *
     * @param array $ids
     * @return bool
     * @throws \Exception If trying to delete all reviews
     */
    public function destroy(array $ids): bool
    {
        // Prevent deletion of all reviews if no IDs specified
        if (empty($ids)) {
            throw new \Exception('Cannot delete all reviews. Please specify IDs.');
        }
        
        return $this->repository->delete($ids);
    }

    /**
     * Get reviews for a specific model.
     *
     * @param string $modelType
     * @param int $modelId
     * @return Collection
     */
    public function getReviewsByModel(string $modelType, int $modelId): Collection
    {
        return $this->repository->getReviewsByModel($modelType, $modelId);
    }

    /**
     * Get reviews by author (user).
     *
     * @param int $userId
     * @return Collection
     */
    public function getReviewsByUser(int $userId): Collection
    {
        return $this->repository->getReviewsByUser($userId);
    }
    
    /**
     * Get average rating for a specific model.
     *
     * @param string $modelType
     * @param int $modelId
     * @return float
     */
    public function getAverageRating(string $modelType, int $modelId): float
    {
        return $this->repository->getAverageRating($modelType, $modelId);
    }
}
