<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    { 

        $authorized = false;
        
        if(Auth::user()) {

            $userRoles = Auth::user()->roles; 
            // $userRoles = json_decode($userRoles); 
            $userRoles = collect($userRoles->roles); 

            $authorized = false; 
            foreach ($roles as $role) {
                if( $userRoles->contains($role) ) {
                    $authorized = true; 
                }
            }  
 
            if($authorized === false && !Auth::user()->isAdmin() ) {
                // return \Redirect::route('change.password');  
                abort(401);
            }

        }  

        return $next($request); 
    }
}
