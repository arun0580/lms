<?php


namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Models\Course as ModelsCourse;
use App\Models\Files;
use App\Models\TraineeTest;
use App\Models\TrainingRequests;
use App\Models\Store;
use App\Models\TrainingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\RequestTrainingNotification;
use App\Models\Notification;
use Route;

class schedule extends Controller
{
    protected $breadcrumb;

    public function __construct()
    {
        $this->middleware('auth');

        $this->breadcrumb = createBreadcrumbs(request()->segments());
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $currentDate = Carbon::now()->format('Y-m-d H:i:s'); 
        $trainingSchedules = TrainingSchedule::where('trainer_id',Auth::user()->id)->get();
        
        $breadcrumb = $this->breadcrumb;
        return view(Route::currentRouteName(),compact('breadcrumb','trainingSchedules'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /*if ( Auth::user()->isTrainer() ) {
        
            $userId = Auth::user()->id;

        $stores = Store::where('created_by', $userId)->get();

        }else{*/

           $stores=Store::all();

      //  }

        if ( Auth::user()->isTrainer() ) {
        
            $userId = Auth::user()->id;

        $courses = ModelsCourse::where('user_id', $userId)->get();

        }else{

            $courses = ModelsCourse::all();
        }

        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'stores'=>$stores,'courses'=>$courses]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'requestDate' => 'required',
            'requestTime' => 'required',
            'requestEndTime' => 'required',
            'course' => 'required',
            'store' => 'required',
        ]);
        DB::beginTransaction();
        try{
            $requestDate = Carbon::parse($request->requestDate.' '.$request->requestTime)->format('Y-m-d H:i:s');
            $requestEndDate = Carbon::parse($request->requestDate.' '.$request->requestEndTime)->format('Y-m-d H:i:s');
            $trainingSchedule = new TrainingSchedule();
            $trainingSchedule->date_from = $requestDate;
            $trainingSchedule->date_to = $requestEndDate;
            $trainingSchedule->course_id = $request->course;
            $trainingSchedule->store_id = $request->store;
            $trainingSchedule->trainer_id = Auth::user()->id;
            $trainingSchedule->save();

            DB::commit();
            return redirect()->back()->with('success','Training Schedule Created Successfully');
        } catch (\Exception $e) {
            DB::rollback();
            echo $e->getMessage();exit();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $trainingshedule = TrainingSchedule::find($id);
        $stores=Store::all();

        if ( Auth::user()->isTrainer() ) {
        
            $userId = Auth::user()->id;

        $courses = ModelsCourse::where('user_id', $userId)->get();

        }else{

            $courses = ModelsCourse::all();
        }

        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'courses'=>$courses,'stores'=>$stores,'trainingshedule'=>$trainingshedule]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'requestDate' => 'required',
            'requestTime' => 'required',
            'requestEndTime' => 'required',
            'course' => 'required',
            'store' => 'required',
        ]);
        DB::beginTransaction();
        try{
            $requestDate = Carbon::parse($request->requestDate.' '.$request->requestTime)->format('Y-m-d H:i:s');
            $requestEndDate = Carbon::parse($request->requestDate.' '.$request->requestEndTime)->format('Y-m-d H:i:s');
           // $trainingSchedule = new TrainingSchedule();
            $trainingSchedule = trainingSchedule::findOrFail($id);
            $trainingSchedule->date_from = $requestDate;
            $trainingSchedule->date_to = $requestEndDate;
            $trainingSchedule->course_id = $request->course;
            $trainingSchedule->store_id = $request->store;
            $trainingSchedule->save();

            DB::commit();
            return redirect()->back()->with('success','Training Schedule updated Successfully');
        } catch (\Exception $e) {
            DB::rollback();
            echo $e->getMessage();exit();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function deleteSchedule(Request $request)
    {
       

        $schedule = trainingSchedule::find($request['scheduleId']);
        $schedule->deleted_at = Carbon::parse(now())->format('Y-m-d H:i:s');
        $schedule->save();

       
        return response()->json(['success' => 'Schedule deleted successfully.']);
    }

    
}
