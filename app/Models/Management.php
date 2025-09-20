<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Management extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'managements';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'user_id',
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
     * Get the user that owns the management.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the departments for the management.
     */
    public function departments()
    {
        return $this->hasMany(Department::class);
    }
    
    /**
     * The projects that belong to the management.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'management_project');
    }
}
