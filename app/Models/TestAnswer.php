<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestAnswer extends Model
{
    use HasFactory;

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'test_id',
        'question_id',
        'answer_id'
    ];

    public function test()
    {
        return $this->hasOne(TraineeTest::class,'id','test_id');
    }

    public function question()
    {
        return $this->hasOne(Question::class,'id','question_id');
    }

    public function isCorrect()
    {
        return $this->answer_id === $this->question->questionAnswer->id;
    }

    public function answer()
    {
        return $this->hasOne(QuestionOption::class,'id','answer_id');
    }
}
