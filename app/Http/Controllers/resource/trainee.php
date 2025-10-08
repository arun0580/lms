<?php

namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Mail\UserCreateNotification;
use App\Models\Course;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Route;

class trainee extends Controller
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
        /*if ( Auth::user()->isTrainer() ) {
        $trainees = User::where('role', 'trainee')
        ->where('created_by', Auth::user()->id)
        ->get();
        }else{*/

            $trainees = User::where('role', 'trainee')->get();     
       // }
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'trainees'=>$trainees]);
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

       // }
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'stores'=>$stores]);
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
            'first_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
           // 'gender' => 'required|string|max:255',
            'store' => 'required',
           // 'password' => 'required|string|min:8|confirmed',
            'password' => 'required|string|min:8',
        ]);
        try{
            $user = new User();
            $user->first_name = $request->first_name;
            if($request->has('last_name')){
                $user->last_name = $request->last_name;
            }
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->role = 'trainee';
            //$user->gender = $request->gender;
            $user->store_id = $request->store;
            $user->store_role = 'staff';
            $user->created_by = Auth::user()->id;
            $user->save();

            $details = [
                'message1' => config('app.name').' created a trainee account for you, please see the username and auto generated password below.',
                'message2' => 'Please change the password and continue to use the system.',
                'name' => $user->first_name.' '.$user->last_name,
                'email' => $user->email,
                'password' => $request->password
            ];
            Mail::to($request->email)->send(new UserCreateNotification($details));

            return redirect()->route('admin.trainee.index')->with('success','Trainee Created Successfully');
        } catch (\Exception $e) {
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
        $trainee = User::where('id', $id)->first(); // Retrieve the first result

        $stores=Store::all();


        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'trainee'=>$trainee,'stores'=>$stores]);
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
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'store' => 'required',
            'password' => 'required|string|min:8',
        ]);
        try{
            $user = User::findOrFail($id);
            $user->first_name = $request->first_name;
            if($request->has('last_name')){
                $user->last_name = $request->last_name;
            }
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->store_id = $request->store;
            $user->save();

          /*  $details = [
                'message1' => config('app.name').' created a trainee account for you, please see the username and auto generated password below.',
                'message2' => 'Please change the password and continue to use the system.',
                'name' => $user->first_name.' '.$user->last_name,
                'email' => $user->email,
                'password' => $request->password
            ];
            Mail::to($request->email)->send(new UserCreateNotification($details));*/

            return redirect()->route('admin.trainee.index')->with('success','Trainee Updated Successfully');
        } catch (\Exception $e) {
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
    public function deleteTrainee(Request $request)
    {
       

        $trainee = User::find($request['userId']);
        $trainee->deleted_at = Carbon::parse(now())->format('Y-m-d H:i:s');
        $trainee->save();

       
        return response()->json(['success' => 'Trainee deleted successfully.']);
    }
}
