<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\Userr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserrController;
use Validator;


class UserrController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Userr::all();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        return Userr::findOrFail($id);
    }
 
    public function create()
    {

    }

    public function register()
    {
        return view('users.register');
    }

    public function admin()
    {
        return view('userrs.admin'.compact('userrs'));
    }

    public function user()
    {
        return view('userrs.user'.compact('userrs'));
    }

    public function ask()
    {
        return view('userrs.ask'.compact('userrs'));
    }

    public function viewUsers(){
        $users = Userr::orderBy('id','desc')->paginate(5);
        return view('users.viewUsers', compact('users'));
    }
    /**
    * Store a newly created resource in storage.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\Response
    */


    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('users'),
            ],
            'password' => 'required|min:6',
            'role' => 'required','role',
        ]);

    
        $existingUser = Userr::where('email', $request->email)->first();
        $id = Userr::where('email', $request->email)->pluck('id')->first();


        if ($existingUser) {
            return redirect()->back()->withInput()->withErrors(['email' => 'This email is already registered.']);
        }
        
        Userr::create($request->only(['user_name', 'email', 'password', 'role']));
        $id = Userr::where('email', $request->email)->pluck('id')->first();

        if ($request->role=='admin') {
            return redirect()->route('userrs.admin',$id)->with('success', 'User has been created successfully.');
        }
        else{
            return redirect()->route('userrs.user',$id);
        }
    } 
    
    public function login(Request $request , Userr $userr )
    {
        $credentials = $request->validate([
            'email' => ['required',],
            'password' => ['required',],
        ]);
        $existingEmail = Userr::where('email', $request->email)->first();
        $existingPassword = Userr::where('password', $request->password)->first();
        $id = Userr::where('email', $request->email)->pluck('id')->first();
        $role = Userr::where('email', $request->email)->pluck('role')->toArray();

        if ($existingEmail && $existingPassword) {
                return redirect()->route('userrs.'.$role[0],$id)->with('success', 'User has been created successfully.');
            }

        else{
            return redirect()->back()->with('alert','This email or password is Not Exsit.');
        }
}



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Userr  $userr
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Userr  $userr
     * @return \Illuminate\Http\Response
     */
    public function edit(Userr $userr)
    {
        return view('userrs.admin'.compact('userr'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Userr  $userr
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        $userr = Userr::findOrFail($id);

        $validatedData = $request->validate([
            'user_name' => 'required|string',
            'email' => [
                'required',
                'email',
                Rule::unique('users'),
            ],
            'password' => 'required|min:6',
            'role' => 'required','role',
        ]);

        $userr->update($validatedData);
        return $userr;
    }

    public function post(Request $request)
    {

        $validatedData = $request->validate([
            'user_name' => 'required|string',
            'email' => [
                'required',
                'email',
                Rule::unique('users'),
            ],
            'password' => 'required|min:6',
            'role' => 'required','role',
        ]);

        return Userr::create($validatedData)->json(['message' => 'Added']);


    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Userr  $userr
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $userr=Userr::findOrFail($id);
        $userr->delete();
        return response()->json(['message' => 'deleted']);
    }

    public function delete(Userr $userr)
    {
        $userr->delete();
        return redirect()->route('userrs.data')->with('success','Service has
        been deleted successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Userr  $userr
     * @return \Illuminate\Http\Response
     */

    public function profile()
    {
        return view('userrs.user'.compact('userrs'));
    
    }
    public function data()
    {
        return view('home');
    
    }

}

