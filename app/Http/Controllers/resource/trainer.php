<?php

namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Mail\UserCreateNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Route;

class trainer extends Controller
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
        $trainers = User::where('role', 'trainer')->get();
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'trainers'=>$trainers]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb]);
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
            //'gender' => 'required|string|max:255',
            //'password' => 'required|string|min:8|confirmed',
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
            $user->role = 'trainer';
           // $user->gender = $request->gender;
            $user->save();

            $details = [
                'message1' => config('app.name').' created a trainer account for you, please see the username and auto generated password below.',
                'message2' => 'Please change the password and continue to use the system.',
                'name' => $user->first_name.' '.$user->last_name,
                'email' => $user->email,
                'password' => $request->password
            ];
            Mail::to($request->email)->send(new UserCreateNotification($details));

            return redirect()->route('admin.trainer.index')->with('success','Trainer Created Successfully');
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
        $trainer = User::where('id', $id)->first(); // Retrieve the first result

        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'trainer'=>$trainer]);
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
            $user->save();

           /* $details = [
                'message1' => config('app.name').' created a trainer account for you, please see the username and auto generated password below.',
                'message2' => 'Please change the password and continue to use the system.',
                'name' => $user->first_name.' '.$user->last_name,
                'email' => $user->email,
                'password' => $request->password
            ];
            Mail::to($request->email)->send(new UserCreateNotification($details));*/

            return redirect()->route('admin.trainer.index')->with('success','Trainer updated Successfully');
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

    public function deleteTrainer(Request $request)
    {
       

        $trainer = User::find($request['userId']);
        $trainer->deleted_at = Carbon::parse(now())->format('Y-m-d H:i:s');
        $trainer->save();

       
        return response()->json(['success' => 'Trainer deleted successfully.']);
    }
}
