<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\Auth\StatefulGuard;
use Laravel\Fortify\Contracts\RegisterResponse;

use App\Models\User;
use Session;
use Hash;

class UserRegisterController extends Controller
{
     /**
     * The guard implementation.
     *
     * @var \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected $guard;

    /**
     * Create a new controller instance.
     *
     * @param  \Illuminate\Contracts\Auth\StatefulGuard  $guard
     * @return void
     */
    public function __construct(StatefulGuard $guard)
    {
        $this->guard = $guard;
    }

        
    /**
     * User registration when user table is empty.
     *
     * @param  mixed $request
     * @return \Laravel\Fortify\Contracts\RegisterResponse
     * @return void
     */
    public function register(Request $request) 
    {
        if(User::count() == 0){
            $this->validate($request, [
                'userName' => 'required',
                'fatherName' => 'required',
                'gender' => 'required',
                'email' =>'required|email|unique:users',
                'password'=>['required', 'confirmed', 'min: 8'],
                'utype'=>'required',
    
            ]);
    
          
            $user = new User;
            $user->name = $request->userName;
            $user->father = $request->fatherName;
            $user->gender = $request->gender;
            $user->email = $request->email;
            // Password Encryption 
            $user->password = Hash::make($request->password);
            $user->utype = $request->utype;
            $user->save();

            // login to system
            $this->guard->login($user);

            Session::flash('success', "User Login Successfully.");
            // redirect to home paage using default registeration route throug interface.
            return app(RegisterResponse::class);
        }else{
            // if user exist in the database show an error message.
            Session::flash('error', 'User first registration process already finished.');
            return redirect()->back();
        }
            
    }
}
