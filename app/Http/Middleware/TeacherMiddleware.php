<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;
use Session;

class TeacherMiddleware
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
        if(Auth::user() && (Auth::user()->utype == 'teacher' || Auth::user()->utype == 'admin')){
            return $next($request);
        }
        Session::flash('error', 'Access Denied!');
        return redirect()->back();
    }
}
