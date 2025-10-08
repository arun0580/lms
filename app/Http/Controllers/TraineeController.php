<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use App\Models\TrainingSchedule;
use Illuminate\Http\Request;

class TraineeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
      $userstore =  Auth::user()->store_id;

        $courses = Course::with('trainingSchedules')
        ->whereHas('trainingSchedules', function ($query) use ($userstore) {
            $query->where('store_id', $userstore);
        })->get();
        //$courses = Course::all();

        //dd($courses->toSql());

        //print_r($courses);exit();
        return view('trainee',compact('courses'));
    }
}
