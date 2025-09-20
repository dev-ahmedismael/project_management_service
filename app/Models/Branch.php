<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'manager_id',
        'country_id',
        'name',
        'code',
        'building_number',
        'street',
        'district',
        'city',
        'postal_code',
        'lat',
        'long',
        'dimensions',
        'status',
        'users_id'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name' => 'json',
        'building_number' => 'integer',
    ];

    /**
     * Get the manager that owns the branch.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get the country that owns the branch.
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the user that owns the branch.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
    
    /**
     * The projects that belong to the branch.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'branch_project');
    }
}
