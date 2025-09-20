<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'management_id',
        'manager_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name' => 'json',
    ];

    /**
     * Get the management that owns the department.
     */
    public function management()
    {
        return $this->belongsTo(Management::class);
    }

    /**
     * Get the manager that owns the department.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * The users that belong to the department.
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    
    /**
     * The projects that belong to the department.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'department_project');
    }
}
