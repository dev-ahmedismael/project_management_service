<?php

namespace App\Models;

use App\Enums\Tasks\TaskPriorityEnum;
use App\Enums\Tasks\TaskTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_id',
        'status_id',
        'assignee_id',
        'title',
        'description',
        'type',
        'priority',
        'assigned_by',
        'start_datetime',
        'end_datetime',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'type' => TaskTypeEnum::class,
        'priority' => TaskPriorityEnum::class,
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [];

    /**
     * Get the project that owns the task.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the status that owns the task.
     */
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * Get the user that is assigned to the task.
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Get the user that assigned the task.
     */
    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * The sprints that belong to the task.
     */
    public function sprints()
    {
        return $this->belongsToMany(Sprint::class, 'sprint_task')
                    ->withTimestamps();
    }
    
    /**
     * Get the work logs for the task.
     */
    public function workLogs()
    {
        return $this->hasMany(WorkLog::class);
    }
    
    /**
     * Get the comments for the task.
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
