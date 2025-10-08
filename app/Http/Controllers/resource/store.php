<?php

namespace App\Http\Controllers\resource;

use App\Http\Controllers\Controller;
use App\Mail\UserCreateNotification;
use App\Models\Store as UserStore;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Route;

class store extends Controller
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
       /* if ( Auth::user()->isTrainer() ) {
            $store = User::where('role', 'store')
        ->whereHas('store', function ($query) {
            $query->where('created_by', Auth::user()->id); // Additional condition
        })
        ->with('store')
        ->get();

        }else{*/

           // $store = User::where('role', 'store')->get();
           $store = User::where('role', 'store')
           ->whereHas('store', function ($query) {
               $query->whereNull('deleted_at'); // Additional condition
           })
           ->with('store')
           ->get();
      //  }
       
        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'store'=>$store]);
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
            'store_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            //'pin_code' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            //'gender' => 'required|string|max:255',
            //'password' => 'required|string|min:8|confirmed',
            'password' => 'required|string|min:8',
        ]);

        DB::beginTransaction();
        try{
            $store = new UserStore();
            $store->store_name = $request->store_name;
            $store->address = $request->address;
           // $store->pin_code = $request->pin_code;
            $store->created_by = Auth::user()->id;

            $store->save();

            $user = new User();
            $user->first_name = $request->first_name;
            if($request->has('last_name')){
                $user->last_name = $request->last_name;
            }
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->role = 'store';
            //$user->gender = $request->gender;
            $user->store_id = $store->id;
            $user->store_role = 'owner';
            $user->save();
            DB::commit();

            $details = [
                'message1' => config('app.name').' created a store account for you, please see the username and auto generated password below.',
                'message2' => 'Please change the password and continue to use the system.',
                'name' => $user->first_name.' '.$user->last_name,
                'email' => $user->email,
                'password' => $request->password
            ];
            Mail::to($request->email)->send(new UserCreateNotification($details));

            return redirect()->route('admin.store.index')->with('success','Store Created Successfully');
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
       
       $store = UserStore::where('id', $id)
       ->whereHas('users', function ($query) use ($id) {
           $query->where('store_role', 'owner')->where('store_id', $id);
       })
       ->with(['users' => function ($query) {
           $query->where('store_role', 'owner'); // Filter users with store_role = owner
       }])
       ->first(); // Retrieve the first result

if ($store) {
    // Access the users relation and filter by store_role = owner
    $owner = $store->users->where('store_role', 'owner')->first();
} 

        return view(Route::currentRouteName(),['breadcrumb'=>$this->breadcrumb,'store'=>$store,'owner'=>$owner]);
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
            'store_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            //'pin_code' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            //'email' => 'required|string|email|max:255|unique:users',
            'email' => 'required|email|unique:users,email,'.$request->store_Owner_id,
            //'gender' => 'required|string|max:255',
            //'password' => 'required|string|min:8|confirmed',
            'password' => 'required|string|min:8',
        ]);


        DB::beginTransaction();
        try{
            $store = UserStore::findOrFail($id);
            $store->store_name = $request->store_name;
            $store->address = $request->address;
           // $store->pin_code = $request->pin_code;
           // $store->created_by = Auth::user()->id;

            $store->save();

            $user =  User::where('store_role', 'owner')->where('store_id', $id)->firstOrFail();
            $user->first_name = $request->first_name;
            if($request->has('last_name')){
                $user->last_name = $request->last_name;
            }
            $user->email = $request->email;
            if($request->has('password')){
            $user->password = bcrypt($request->password);
            }
           
            $user->save();
            DB::commit();

            /*$details = [
                'message1' => config('app.name').' created a store account for you, please see the username and auto generated password below.',
                'message2' => 'Please change the password and continue to use the system.',
                'name' => $user->first_name.' '.$user->last_name,
                'email' => $user->email,
                'password' => $request->password
            ];
            Mail::to($request->email)->send(new UserCreateNotification($details));*/

            return redirect()->route('admin.store.index')->with('success','Store updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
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

    public function deleteStore(Request $request)
    {
       

        $store = UserStore::find($request['store_id']);
        $store->deleted_at = Carbon::parse(now())->format('Y-m-d H:i:s');
        $store->save();

        $users = User::where('store_id', $request['store_id'])->get();

        foreach ($users as $user) {
            $user->deleted_at = now()->format('Y-m-d H:i:s');
            $user->save();
        }

        

        return response()->json(['success' => 'Store deleted successfully.']);
    }
}
