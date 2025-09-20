<?php

namespace App\Repositories\V1\Review;

use App\Models\Review;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ReviewRepository
{
    protected $model;

    public function __construct(Review $model)
    {
        $this->model = $model;
    }

    /**
     * Get all reviews with pagination.
     *
     * @return LengthAwarePaginator
     */
    public function getAll(): LengthAwarePaginator
    {
        return $this->model->with('user')->paginate(10);
    }

    /**
     * Get a specific review by ID.
     *
     * @param int $id
     * @return Review|null
     */
    public function find(int $id): ?Review
    {
        return $this->model->with('user')->find($id);
    }

    /**
     * Create a new review.
     *
     * @param array $data
     * @return Review
     */
    public function create(array $data): Review
    {
        return $this->model->create($data);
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
        $review = $this->find($id);
        
        if ($review) {
            $review->update($data);
            return $review->fresh();
        }
        
        return null;
    }

    /**
     * Delete review(s) by ID(s).
     *
     * @param array $ids
     * @return bool
     */
    public function delete(array $ids): bool
    {
        return $this->model->whereIn('id', $ids)->delete();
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
        return $this->model->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get reviews by author (user).
     *
     * @param int $userId
     * @return Collection
     */
    public function getReviewsByUser(int $userId): Collection
    {
        return $this->model->where('author', $userId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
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
        return $this->model->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->avg('revive') ?: 0;
    }
}
