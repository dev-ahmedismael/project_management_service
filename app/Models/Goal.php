<?php

// app/Models/Goal.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;

class Goal extends Model
{
    protected $fillable = ['title', 'description'];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];
    
    /**
     * The projects that belong to the goal.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'goal_project');
    }
}
