<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use \Carbon\Carbon;
use \App\Models\User;
use Redirect; 

class UserController extends Controller
{
    //
    public function index(Request $request)
    {   
        $user = collect();
        $user = User::select("users.*");
        $user = $user->get();
        return view("pages.user.index", compact('user'));
    }

    public function create(Request $request)
    {    
        $user = new User();
        return view("pages.user.add", compact('user'));
    }

    public function store(Request $request)
    {
        $validation = array();
        
        if (!$request->uid) {

            $validation["fullname"] = 'required|max:100';
            $validation["username"] = 'required|max:100|unique:users';
            $validation["email"] = 'required|max:100|unique:users';
            
            $user = new \App\Models\User();
            $user->fullname = $request->fullname;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->created_by = Auth::user()->username;

        } else {  
            $user = \App\Models\User::findOrFail($request->uid); 
        }

        $validator = Validator::make(
            $request->all(),
            $validation
        );
        
        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        } else {
                
                $user->password = Hash::make($request->password);
                $user->roles = $request->roles;
                $user->active = $request->active;
                $user->updated_by = Auth::user()->username;
                $user->save();

                if (!$request->uid) { 
                    return redirect(route('user'))->with(["result" => "success", "message" => "Add User, $user->email has been Created !! "]);
                } else { 
                    return redirect(route('user'))->with(["result" => "success", "message" => "Data User, $user->email has been Updated !! "]);
                }
        }
    }

    public function edit(Request $request, $id)
    {
        $user = User::findOrFail($id); 
        return view("pages.user.edit", compact('user'));
    }

    public function destroy($id)
    {
        $register = User::where('id', $id)->delete();
        return redirect(route('user'))->with(["result" => "success", "message" => "Data has been Deleted !! "]);
    }
}
