<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_id',
        'name',
        'start_date',
        'end_date',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Get the project that owns the sprint.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    /**
     * The tasks that belong to the sprint.
     */
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'sprint_task')
                    ->withTimestamps();
    }
}
