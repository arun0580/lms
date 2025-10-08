<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'training_schedule';

    protected $fillable = [
        'date_from',
        'date_to',
        'course_id',
        'trainer_id',
        'store_id',
    ];

      // Define relationships to other models, if applicable
      public function course(){
        return $this->hasOne(Course::class,'id','course_id');
    }

    public function trainer(){
        return $this->hasOne(User::class,'id','trainer_id');
    }

    public function store(){
        return $this->hasOne(Store::class,'id','store_id');
    }
    
    public function thumbnail()
    {
        return $this->hasOne(Files::class, 'id', 'thumbnail_id');
    }
}
