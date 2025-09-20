<?php

namespace App\Models;

use App\Observers\Profile\ProfileObserve;
use Illuminate\Database\Eloquent\Model;
use Nnjeim\World\Models\Country;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Profile extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = [
        'user_id',
        'department_id',
        'job_id',
        'branch_id',
        'country_id',
        'city',
        'emp_number',
        'full_name',
        'nationalID',
        'birthday',
        'gender',
        'marital_status',
        'religion',
        'skills',
        'strength_points',
        'weakness_points',
        'schedule_type',
     ];

    //  start relationships
        public function department(){
            return $this->belongsTo(Department::class,'department_id','id')->withDefault();
        }
        public function job(){
            return $this->belongsTo(Job::class,'job_id','id')->withDefault();
        }
        public function branch(){
            return $this->belongsTo(Branch::class,'branch_id','id')->withDefault();
        }
        public function country(){
            return $this->belongsTo(Country::class,'country_id','id')->withDefault();
        }
    //  end relationships

    protected $casts =[
        'skills'=>'array',
        'strength_points'=>'array',
        'weakness_points'=>'array',
    ];

    protected static function booted(): void
    {
        parent::booted();

        static::observe(ProfileObserve::class);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaCollection('avatar')
             ->singleFile();        
    }
}