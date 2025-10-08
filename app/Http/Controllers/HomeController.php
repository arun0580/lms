<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course as ModelsCourse;
use App\Models\Store as UserStore;
use Illuminate\Http\Request;

class HomeController extends Controller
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
        $trainerCount = User::where('role', 'trainer')->count();
        $traineeCount = User::where('role', 'trainee')->count();
        $courseCount = ModelsCourse::count();
        $storeCount = UserStore::count();
        return view('admin',compact('trainerCount','traineeCount','courseCount','storeCount'));
    }
}
