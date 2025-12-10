<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubClass;
use App\Models\BaseClass;
use App\Models\User;
use App\Models\School;
use Input;
use Session;


class SubClassController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sub_classes = SubClass::all();
        
        $schools = School::all();
        // $base_classes = BaseClass::all();
        $users = User::all();
        return view('home.sub_class.index', compact('sub_classes', 'schools', 'users'));
    }

    public function get_createSubClass(Request $request){
       
        $school_id = $request->id;
        
        $base_classes = BaseClass::where('school_id', '=', $school_id)->get();
        
        $x ='';
        foreach($base_classes as $base_class){
            $x.='
                <option value="'.$base_class->id.'">'.$base_class->name.'</option>
            ';
        }
        return '<option value="">Select Base Class Name</option>'.$x;
        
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'base_class' => 'required',
            'name' => 'required', 
        ]);
        $sub_class = new SubClass;
        $sub_class->base_class_id = $request->base_class;
        $sub_class->name = $request->name;
        $sub_class->save();
        Session::flash('success', 'Sub class created successfully.');
        return redirect()->route('sub_classes');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SubClass  $subClass
     * @return \Illuminate\Http\Response
     */
    public function show(SubClass $subClass)
    {
        //
    }
    public function sub_class_users($sub_class_id){
        $schools = School::all();
        $sub_class = SubClass::find($sub_class_id);
        $students = User::where('class_id', '=', $sub_class_id)->where('utype', 'LIKE', 'student')->get();
        return view('home.sub_class.users', compact('sub_class', 'students', 'schools'));
    }

    public function get_StudentsList(Request $request){
        
        $school_id = $request->id;
       
        $students = User::where('school_id', '=', $school_id)
        ->where('utype', '=', 'student')
        ->where('class_id','=',null)
        ->get();
        
       
        $x ='';
        foreach($students as $student){
            $x.='
                <option value="'.$student->id.'">'.$student->name.'</option>
            ';
        }
        return '<option value="">Select New Student</option>'.$x;
       

    }
    
    public function sub_class_addStudent(Request $request, $class_id){
        $this->validate($request, [
            'student' => 'required',
        ]);
        $user_id = $request->student;
        //to find school_id
        $subClass = SubClass::find($class_id);
        $baseClass = BaseClass::find($subClass->base_class_id);
        $school_id = $baseClass->school_id;
        //find that user 
        $user = User::find($user_id);
        if($user->class_id == null){
            $user->class_id = $class_id;
            $user->school_id = $school_id;
            $user->save();
            Session::flash('success', 'Student added to class successfully.');
            return redirect()->back();
        }
        else{
            Session::flash('warning', 'Student already add to a class.');
            return redirect()->back();
        }

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SubClass  $subClass
     * @return \Illuminate\Http\Response
     */
    public function edit($sub_class_id)
    {
        $sub_class = SubClass::find($sub_class_id);
        $schools = School::all();
        return view('home.sub_class.edit', compact('sub_class', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SubClass  $subClass
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $sub_class_id)
    {
        $this->validate($request, [
            'base_class' => 'required',
            'name' => 'required', 
        ]);
        $sub_class = SubClass::find($sub_class_id);
        $sub_class->base_class_id = $request->base_class;
        $sub_class->name = $request->name;
        $sub_class->save();
        Session::flash('success', 'Sub class information updated successfully.');
        return redirect()->route('sub_classes');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SubClass  $subClass
     * @return \Illuminate\Http\Response
     */
    public function destroy($subClass_id)
    {
        $sub_class = SubClass::find($subClass_id);
        // detach related user but not remove from database
        $users = User::where('class_id', '=', $subClass_id)->get();
        foreach($users as $user){
            $user->class_id = null;
            $user->save();
        }
        //Delete related post
        $posts = Post::where('class_id', '=', $subClass_id)->get();
        foreach($posts as $post){
            $postFiles = PostFile::where('post_id', '=', $post->id)->get();
            if(count($PostFiles) != 0){
                foreach($postFiles as $file){
                    if($file->extension == 'jpeg' || $file->extension == 'jpg' || $file->extension == 'png'|| $file->extension == 'gif' || $file->extension == 'svg'){
                        unlink('PostFiles/thumbnils/'.$file->name);
                    }
                    unlink('PostFiles/'.$file->name);
                    $file->delete();
                    }
            }
            $comments = Comment::where('post_id', '=', $post->id)->get();
            if(count($comments) > 0){
                foreach($comments as $comment){
                    $comment->delete();
                }
            }
            
            $post->delete();
        }
        // Delete sub class record from database.
        $sub_class->delete();
        Session::flash('Sub class deleted successfully.');
        return redirect()->back();
    }

    public function deleteUserFromClass($user_id){
        
        $user = User::find($user_id);
        
        $user->class_id = null;
        $user->save();
        Session::flash('success', 'Student deleted from class Successfully.');
        return redirect()->back();
    }
}
