<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;
use Session;
class SchoolAdminMiddleware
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
        if(Auth::user() && Auth::user()->utype == 'admin'){
            return $next($request);
        }
        Session::flash('error', 'Access Denied! - Only school and supper admins have access to this page.');
        return redirect()->back();
    }
}
