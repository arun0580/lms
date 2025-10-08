<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingRequests extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_from','date_to','course_id','trainee_id','trainer_id','store_id'
    ];

    public function course(){
        return $this->hasOne(Course::class,'id','course_id');
    }

    public function trainee(){
        return $this->hasOne(User::class,'id','trainee_id');
    }

    public function trainer(){
        return $this->hasOne(User::class,'id','trainer_id');
    }

    public function store(){
        return $this->hasOne(Store::class,'id','store_id');
    }
}
