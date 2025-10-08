<?php

namespace App\Http\Controllers;

use App\Models\TrainingRequests;
use App\Models\User;
use App\Models\Course as ModelsCourse;
use App\Models\Store as UserStore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainerController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->breadcrumb = createBreadcrumbs(request()->segments());
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        /*$currentDate = Carbon::now()->format('Y-m-d H:i:s'); 
        $trainingRequests = TrainingRequests::where('date_from', '>=', $currentDate)->where('trainer_id',null)->get();
        $acceptedRequests = TrainingRequests::where('date_from', '>=', $currentDate)->where('trainer_id',Auth::user()->id)->get();*/
        $trainerCount = User::where('role', 'trainer')->count();
        $traineeCount = User::where('role', 'trainee')->count();
        $courseCount = ModelsCourse::count();
        $storeCount = UserStore::count();


        return view('trainer',compact('trainerCount','traineeCount','courseCount','storeCount'));
    }
}
