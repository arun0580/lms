<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name','thumbnail_id'
    ];

    public function author(){
        return $this->hasOne(User::class,'id','user_id');
    }

    public function thumbnail(){
        return $this->hasOne(Files::class,'id','thumbnail_id');
    }

    public function files(){
        return $this->belongsToMany(Files::class,'course_files','course_id','file_id');
    }

    public function trainingSchedules()
    {
        return $this->hasMany(TrainingSchedule::class, 'course_id', 'id');
    }
}
