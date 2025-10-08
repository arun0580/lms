<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TraineeTest extends Model
{
    use HasFactory;

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'course_id',
        'test_start',
        'test_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function answers()
    {
        return $this->hasMany(TestAnswer::class,'test_id','id');
    }

    public function scopeList($query)
    {
        return $query->with('answers','answers.question','answers.answer')->get();
    }

    public function scopeGetAnswer($query,$id)
    {
        return $query->with('answers','answers.question','answers.question.questionAnswer','answers.answer')->where('id',$id)->first();
    }

}
