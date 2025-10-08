<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'question',
        'answer',
        'course_id'
    ];

    public function options()
    {
        return $this->hasMany(QuestionOption::class,'question_id','id');
    }

    public function questionAnswer()
    {
        return $this->hasOne(QuestionOption::class,'id','answer');
    }

    public function scopeList($query,$page)
    {
        return $query->whereNotNull('answer')->with('options','questionAnswer')->paginate($page);
    }

    public function scopeRandomList($query)
    {
        return $query->whereNotNull('answer')->with('options','questionAnswer')->orderByRaw("RAND()")->limit(env('TEST_QUESTION_NUMBER',60))->get();
    }
}
