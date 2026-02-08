<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Redirect; 
use \Carbon\Carbon;
use \App\Models\User;
use \App\Models\UserActivity;

class LoginController extends Controller
{
    //
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function login(Request $request)
    {
        return view("pages.login");
    }

        public function actionlogin(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required'
          ]); 
          
        $credentials = $request->only('email', 'password'); 

        if (Auth::guard('web')->attempt($credentials) ) {
            // if successful, then redirect to their intended location 

            $log = new UserActivity();
            $log->username = Auth::user()->username;
            $log->ip_address = $request->ip();
            $log->act_type = "LOGIN"; 
            $log->act_descr = "Success Login from ".$request->ip();
            $log->save(); 
  
            $user = User::where("email", $request->email)->first();
            $user->updated_at = Carbon::now()->format("Y-m-d H:i:s");
            $user->save();

            return Redirect::route('home');
  
        } else {
  
          $user = User::where("email", $request->username)->first();
          if($user) {
            $user->failed_attempts = ($user->failed_attempts) + 1;
  
            if($user->failed_attempts == 5){
              $user->active = 0;
  
              $log = new UserActivity();
              $log->username = Auth::user()->username;
              $log->ip_address = $request->ip();
              $log->act_type = "ATTEMPT-LOGIN";
              $log->act_param = null;
              $log->act_descr = "Attempt Login from ".$request->ip();
              $log->save(); 

            }
            $user->save();
            return Redirect::route('login')->with('error', 'Your account has been disable due to failed attempts. Please contact DSCID administrator.');
  
          }
          return Redirect::route('login')->with('error', 'Invalid Email address or Password!!');
        } 
    }

    public function actionlogout(Request $request)
    { 
      $log = new UserActivity();
      $log->username = Auth::user()->username;
      $log->ip_address = $request->ip();
      $log->act_type = "LOGOUT"; 
      $log->act_descr = "Logout from ".$request->ip();
      $log->save(); 
 
      Auth::guard('web')->logout(); 
      return Redirect::route("login") ;
    } 

    public function signup(Request $request)
    {
        return view("pages.signup");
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
            $user->created_by = "signup-sys";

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
                $user->updated_by = "signup-sys";
                $user->save();

                if (!$request->uid) { 
                    return redirect(route('login'))->with(["result" => "success", "message" => "$user->email has been Created !! "]);
                } else { 
                    return redirect(route('login'))->with(["result" => "success", "message" => "$user->email has been Updated !! "]);
                }
        }
    }
    
}
