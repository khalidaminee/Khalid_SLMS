<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Auth\Middleware\Authenticate;
use Auth;
use Session;

class AdminMiddleware 
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::user() && Auth::user()->utype == 'admin' && Auth::user()->school_id == null){
            return $next($request);
        }
        Session::flash('error', 'Access Denied! - Only Supper Admins have access to this page.');
        return redirect()->back();
        // $guards = empty($guards) ? [null] : $guards;

        // foreach ($guards as $guard) {
        //     if (Auth::guard($guard)->check()) {
        //         if(Auth::user()->utype == 'admin'){
        //             return $next($request);
        //         }
                
        //     }
        // }

        // if(Authenticate){
        //     if(Auth::user()->utype == "admin"){
                
        //     }
        //     else{
        //         Session::flash('warning', 'Access Denied');
        //         return redirect()->back();
        //     }
        // }
        // else{
        //     return redirect()->route('login');
        // }
        
        
    }
}
