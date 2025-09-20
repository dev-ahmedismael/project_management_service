<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'owner_id',
        'key',
        'description',
        'start_datetime',
        'end_datetime',
        'estimated_datetime',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name' => 'json',
        'description' => 'json',
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'estimated_datetime' => 'datetime',
    ];

    /**
     * Get the owner (user) that owns the project.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    
    /**
     * The users that belong to the project.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'project_user');
    }
    
    /**
     * The managements that belong to the project.
     */
    public function managements()
    {
        return $this->belongsToMany(Management::class, 'management_project');
    }
    
    /**
     * The departments that belong to the project.
     */
    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_project');
    }
    
    /**
     * The goals that belong to the project.
     */
    public function goals()
    {
        return $this->belongsToMany(Goal::class, 'goal_project');
    }
    
    /**
     * The branches that belong to the project.
     */
    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_project');
    }
    
    /**
     * The sprints that belong to the project.
     */
    public function sprints()
    {
        return $this->hasMany(Sprint::class);
    }
    
    /**
     * The statuses that belong to the project.
     */
    public function statuses()
    {
        return $this->hasMany(Status::class);
    }
    
    /**
     * The tasks that belong to the project.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
