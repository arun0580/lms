<?php

namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Mail\RequestTrainingNotification;
use App\Models\Notification;
use App\Models\TrainingRequests as ModelsTrainingRequests;
use App\Models\User;
use App\Models\TrainingSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class trainingRequests extends Controller
{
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
        $trainingRequests = ModelsTrainingRequests::where('date_from', '>=', $currentDate)->where('trainer_id',null)->get();
        $acceptedRequests = ModelsTrainingRequests::where('date_from', '>=', $currentDate)->whereNotNull('trainer_id')->get();
        $trainers = User::where('role', 'trainer')->get();
        $breadcrumb = $this->breadcrumb;
        return view(Route::currentRouteName(),compact('breadcrumb','trainingRequests','acceptedRequests','trainers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
            'course_id' => 'required',
            'trainee_id' => 'required',
            'store_id' => 'required',
        ]);
        DB::beginTransaction();
        try{
            $requestDate = Carbon::parse($request->requestDate.' '.$request->requestTime)->format('Y-m-d H:i:s');
            $trainingRequest = new ModelsTrainingRequests();
            $trainingRequest->date_from = $requestDate;
            $trainingRequest->course_id = $request->course_id;
            $trainingRequest->trainee_id = $request->trainee_id;
            $trainingRequest->store_id = $request->store_id;
            $trainingRequest->save();

            $admins = User::where('role','admin')->get();
            if(!empty($admins)){
                foreach($admins as $admin){
                    $notification = new Notification();
                    $notification->name = Auth::user()->first_name . ' requested a training section';
                    $notification->user_id = $admin->id;
                    $notification->icon = 'wb-order bg-red-600 white';
                    $notification->url = route('admin.training-request.index');
                    $notification->save();
                }
            }

            $details = [
                'name' => 'Admin',
                'message1' => '<b>'.Auth::user()->first_name.'</b> has requested a training session on <b>'.$request->requestDate.' '.$request->requestTime.'<b>',
                'message2' => 'Please assign a trainer for the session.',
                'store_nam' => Auth::user()->store->store_name,
                'address' => Auth::user()->store->address,
            ];
            Mail::to(env('CONTACT_MAIL'))->send(new RequestTrainingNotification($details));
            DB::commit();
            return redirect()->back()->with('success','Request Created Successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $trainingRequest = TrainingSchedule::find($id);
        if($request->ajax()){
            $trainingRequest['trainer'] = $trainingRequest->trainer;
            $trainingRequest['trainee'] = $trainingRequest->trainee;
            $trainingRequest['store'] = $trainingRequest->store;
            return $trainingRequest;
        }
        dd($trainingRequest);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        // try{
            $requestDate = Carbon::parse($request->training_request_date)->format('Y-m-d H:i:s');
            $trainingRequest = ModelsTrainingRequests::find($id);
            $trainingRequest->date_from = $requestDate;
            $trainingRequest->trainer_id = $request->trainer_id;
            $trainingRequest->save();


            $details = [
                'name' => '',
                'message1' => '<b>'.$trainingRequest->trainer->first_name.'</b> has accepted your training request and scheduled training on <b>'.$request->training_request_date.'<b>',
                'message2' => '',
                'store_nam' => $trainingRequest->store->store_name,
                'address' => $trainingRequest->store->address,
            ];

            if($request->has('action') && $request->action=='update'){
                $details = [
                    'name' => '',
                    'message1' => '<b>'.$trainingRequest->trainer->first_name.'</b> has updated your training request and scheduled training on <b>'.$request->training_request_date.'<b>',
                    'message2' => '',
                    'store_nam' => $trainingRequest->store->store_name,
                    'address' => $trainingRequest->store->address,
                ];
            }

            if($request->has('action') && $request->action=='update'){
                $notification = new Notification();
                $notification->name = Auth::user()->first_name . ' updated the training section';
                $notification->user_id = $trainingRequest->trainee->id;
                $notification->icon = 'wb-order bg-red-600 white';
                $notification->url = route('trainee.course.show',$trainingRequest->course->id);
                $notification->save();
            }else{
                $notification = new Notification();
                $notification->name = Auth::user()->first_name . ' accepted the training section';
                $notification->user_id = $trainingRequest->trainee->id;
                $notification->icon = 'wb-order bg-red-600 white';
                $notification->url = route('trainee.course.show',$trainingRequest->course->id);
                $notification->save();
            }

            Mail::to($trainingRequest->trainee->email)->send(new RequestTrainingNotification($details));
            if($request->has('action') && $request->action=='update'){
                return redirect()->back()->with('success','Request updated Successfully');
            }
            return redirect()->back()->with('success','Request accepted Successfully');
        // } catch (\Exception $e) {
        //     return redirect()->back()->with('error', $e->getMessage());
        // }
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
}
