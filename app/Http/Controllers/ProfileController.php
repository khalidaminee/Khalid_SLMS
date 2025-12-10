<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Province;
use App\Models\District;
use App\Models\Village;
use Auth;
use Session;
use Image;
use Input;
use Hash;
// use Laravel\Jetstream\Jetstream;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $user = User::find($id);
        $provinces = Province::all();
        return view('home.userProfile.index', compact('user', 'provinces'));
    }

    public function profileImage(Request $request, $user_id){
        
        $this->validate($request, [
            'profile_image' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048|',
        ]);
        $user = User::find($user_id);
        if($request->hasFile('profile_image')){
           
            $image = $request->file('profile_image');
           
            $name = $image->getClientOriginalName();
            $extension = strtolower($image->getClientOriginalExtension());
            
            $fileName = time().$extension;
            if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png' || $extension == 'gif' || $extension == 'svg'){
                
               
                $image_path = public_path('ProfileImages\thumbnils\\');
                
                $img = Image::make($image);
                
                $img->resize(300, 200, function($const){
                    $const->aspectRatio();
                })->save($image_path.$fileName);
                $image->move('ProfileImages/', $fileName);
               
                $user->profile_photo_path = $fileName;
                $user->save();
            }
        }
        Session::flash('success', 'Profile image uploaded successfully');
        return redirect()->back();
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function get_userProfile_district(Request $request){
        $province_id = $request->id;
        
        $districts = District::where('province_id', '=', $province_id)->get();
       
        $x ='';
        foreach($districts as $district){
            $x.='
                <option value="'.$district->id.'">'.$district->name.'</option>
            ';
        }
        return '<option value="">Select District</option>'.$x;
    }
    public function get_userProfile_village(Request $request){
        $district_id = $request->id;
        
        $villages = Village::where('district_id', '=', $district_id)->get();
       
        $x ='';
        foreach($villages as $village){
            $x.='
                <option value="'.$village->id.'">'.$village->village.'</option>
            ';
        }
        return '<option value="">Select Village</option>'.$x;
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        $this->validate($request, [
            'name' => 'required',
            'father' => 'required',
            'gender' => 'required',
          
            'phone' => 'nullable|regex:/(7)[0-9]{8}/'
        ]);

        $user = User::find($id);
        $user->name = $request->name;
        $user->lastName = $request->lastname;
        $user->father = $request->father;
        $user->grandFather = $request->grandFather;
        $user->gender = $request->gender;
       
        $user->phone = $request->phone;
        $user->village_id = $request->village;
        $user->birth_date = $request->birth_date;
        $user->current_village_id = $request->current_village;
        
      
        $user->save();

        Session::flash('success', 'User Profile information updated successfully.');
        return redirect()->back();
    }

    public function updateEmail(Request $request, $user_id){
        $this->validate($request, [
            'email' =>'required|email|unique:users'
        ]);
        $user = User::find($user_id);
        $user->email = $request->email;
        $user->save();
        Session::flash('success', 'User email updated successfully.');
        return redirect()->back();
    }
    public function updatePassword(Request $request, $user_id){
        $this->validate($request, [
           
            'password'=> "required|confirmed|min: 8",
        ]);
      
        
        $user = User::find($user_id);
       
        // $oldPassword = bcrypt($request->old_password);
        if(Hash::check($request->old_password, $user->password)){
            $user->password = Hash::make($request->password);
            $user->save();
            Session::flash('success', 'User password changed successfully.');
            return redirect()->back();
        }
        else{
            Session::flash('error', 'Current password do not match.');
            return redirect()->back();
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
    public function deleteImage($user_id){
        $user = User::find($user_id);
        if($user->profile_photo_path != null){
            unlink('ProfileImages/'.$user->profile_photo_path);
            unlink('ProfileImages/thumbnils/'.$user->profile_photo_path);
            $user->profile_photo_path = null;
            $user->save();
            Session::flash('success', 'Profile photo deleted successfully.');
            return redirect()->back();
        }
        else{
            Session::flash('warning', 'Profile photo not exist.');
            return redirect()->back();
        }
        
    }
    // public function user_sitting(Request $request)
    // {
    //     return Jetstream::inertia()->render($request, 'Profile/Show', [
    //         'sessions' => $this->sessions($request)->all(),
    //     ]);
    // }
}
