<?php

// app/Services/V1/Goal/GoalService.php

namespace App\Services\V1\Goal;

use App\Repositories\V1\Goal\GoalRepository;

class GoalService
{
    protected $repo;

    public function __construct(GoalRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll()
    {
        return $this->repo->all();
    }

    public function show($id)
    {
        return $this->repo->find($id);
    }

    public function store($data)
    {
        return $this->repo->create($data);
    }

    public function update($id, $data)
    {
        return $this->repo->update($id, $data);
    }

    public function destroy($ids)
    {
        $total = $this->count();
        $all = $this->repo->getAllIds();
        $remaining = array_diff($all, $ids);

        if (count($remaining) < 1) {
            return false;
        }

        return $this->repo->delete($ids);
    }

    public function count()
    {
        return $this->repo->count();
    }
    
    /**
     * Get all goals with their related projects
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllWithProjects()
    {
        return $this->repo->getAllWithProjects();
    }
}
