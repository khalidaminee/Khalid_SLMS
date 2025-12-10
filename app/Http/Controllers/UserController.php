<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Hash;
use App\Models\User;
use App\Models\School;
use App\Models\BaseClass;
use App\Models\SubClass;
use App\Models\Province;
use App\Models\District;
use App\Models\Village;
use App\Models\Current_Village;
use App\Models\CurrentAddress;

use App\Models\Post;
use App\Models\PostFile;
use App\Models\Comment;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Test;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Homework;
use App\Models\Homework_Result;

use Session;
use Image;
// use Illuminate\Contracts\Validation\Validator;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $utype = $request->utype;
        $gender = $request->gender;
        $school = $request->filter_school;
        $class = $request->filter_subClass;

        if($utype && $gender && $class){
            $users = User::where('utype', 'LIKE', $utype)->where('gender', 'LIKE', $gender)->where('class_id', '=', $class)->get();
        }elseif($utype && $gender && $school){
            $users = User::where('utype', 'LIKE', $utype)
            ->where('gender', 'LIKE', $gender)->where('school_id', '=', $school)->get();
        }elseif($utype && $class){
            $users = User::where('utype', 'LIKE', $utype)->where('class_id', '=', $class)->get();
        }elseif($utype && $school){
            $users = User::where('utype', 'LIKE', $utype)->where('school_id', '=', $school)->get();
        }elseif($utype && $gender){
            $users = User::where('utype', 'LIKE', $utype)->where('gender', 'LIKE', $gender)->get();
        }elseif($utype){
            $users = User::where('utype', 'LIKE', $utype)->get();
        }elseif($gender){
            $users = User::where('gender', 'LIKE', $gender)->get();
        }elseif($class){
            $users = User::where('class_id', '=', $class)->get();
        }elseif($school){
            $users = User::where('school_id', '=', $school)->get();
        }else{
        $users = User::all();
        }
        $schools = School::all();
        return view('home.user.index', compact('users', 'schools'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $schools = School::all();
        
        $provinces = Province::all();
        return view('home.user.create', compact('schools', 'provinces'));
    }

    public function get_user_class(Request $request){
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
    public function get_user_subClass(Request $request){
        $base_class_id = $request->id;
        
        $sub_classes = SubClass::where('base_class_id', '=', $base_class_id)->get();
       
        $x ='';
        foreach($sub_classes as $sub_class){
            $x.='
                <option value="'.$sub_class->id.'">'.$sub_class->name.'</option>
            ';
        }
        return '<option value="">Select Sub Class Name</option>'.$x;
    }
    public function get_user_district(Request $request){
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
    public function get_user_village(Request $request){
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
        
        $this->validate($request, [
            'name' => 'required',
            'father' => 'required',
            'gender' => 'required',
            'email' =>'required|email|unique:users',
            'password'=>['required', 'confirmed', 'min: 8'],
            'utype'=>'required',
            'phone' => 'nullable|regex:/(7)[0-9]{8}/',
            'image' => 'nullable|max:2048',
            // 'phone' => 'nullable|numeric|min:9',


        ]);

      
        $user = new User;
        $user->name = $request->name;
        $user->lastName = $request->lastname;
        $user->father = $request->father;
        $user->grandFather = $request->grandFaher;
        $user->gender = $request->gender;
        $user->email = $request->email;
        // Password Encryption 
        $user->password = Hash::make($request->password);
        //End of Password Encryption
        $user->utype = $request->utype;
        $user->phone = $request->phone;
        $user->village_id = $request->village;
        $user->current_village_id = $request->current_village;
        $user->birth_date = $request->birth_date;
        if($request->utype == "teacher"){
            $this->validate($request, [
                'school' => 'required'
            ]);
            $user->school_id = $request->school;
            // $user->class_id = $request->sub_class;
        }
        if($request->utype == "student"){
            $this->validate($request, [
                'school' => 'required',
                'sub_class' => 'required'
            ]);
            $user->school_id = $request->school;
            $user->class_id = $request->sub_class;
        }else{
            $user->school_id = $request->school;

        }
        // User's Image Uploading
        if($request->hasFile('image')){
            $image = $request->file('image');
            $name = $image->getClientOriginalName();
            $extension = strtolower($image->getClientOriginalExtension());
            
            $fileName = time().$extension;
            if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png' || $extension == 'gif' || $extension == 'svg'){
                //save small size image in the folder
                $image_path = public_path('ProfileImages\thumbnils\\');
                $img = Image::make($image);
                $img->resize(300, 200, function($const){
                    $const->aspectRatio();
                })->save($image_path.$fileName);
                //save orignal image into folder
                $image->move('ProfileImages/', $fileName);
                //save name of image into database
                $user->profile_photo_path = $fileName;
                
            }
        }
      
        $user->save();
        
        Session::flash('success', 'User registration done successfully.');
        return redirect()->back();


        //Curren Address
        // $current_add = [
        //     'current_village_id' => $request->current_village
        // ];
        // $user->currentAddress()->create($current_add);



        // $current = new CurrentAddress;
        
        // $current->user_id = $user->id;
        // $current->current_village_id = $request->current_village;
        // $current->save();
        

        

        
    }

    // $this->validate($request, [
    //     'email' =>  'required|email',
    //     'password' => 'required'
    // ]);
    // $credentials = $request->only('email', 'password');
    // if(Auth::attempt($credentials)){
    //     return redirect()->intended('dashboard');
    // }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {  
        $user = User::find($id);

       
        $current = CurrentAddress::where('user_id', '=', $id)->first();
        
        $main = Village::find($user->village_id);
        $current = Village::find($user->current_village_id);
        
        return view('home.user.show', compact('user', 'main', 'current'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        //main address
        $main = Village::find($user->village_id);
        //current address
        $current = Village::find($user->current_village_id);

        $schools = School::all();
        $provinces  = Province::all();
        return view('home.user.edit', compact('user', 'schools', 'provinces', 'main', 'current'));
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
            'utype'=>'required',
            'phone' => 'nullable|regex:/(7)[0-9]{8}/'
            // 'phone' => 'nullable|numeric|min:9'

        ]);

        $user = User::find($id);
        $user->name = $request->name;
        $user->lastName = $request->lastname;
        $user->father = $request->father;
        $user->grandFather = $request->grandFather;
        $user->gender = $request->gender;
        $user->utype = $request->utype;
        $user->phone = $request->phone;
        $user->village_id = $request->village;
        $user->birth_date = $request->birth_date;
        $user->current_village_id = $request->current_village;
        if($request->utype == "teacher"){
            $this->validate($request, [
                'school' => 'required'
            ]);
            $user->school_id = $request->school;
            // $user->class_id = $request->sub_class;
        }
        if($request->utype == "student"){
            $this->validate($request, [
                'school' => 'required',
                'sub_class' => 'required'
            ]);
            $user->school_id = $request->school;
            $user->class_id = $request->sub_class;
        }else{
            $user->school_id = $request->school;

        }
      
         // User's Image Uploading
         if($request->hasFile('image')){
             if($user->profile_photo_path != null){
                 unlink('ProfileImages/thumbnils/'.$user->profile_photo_path);
                 unlink('ProfileImages/'.$user->profile_photo_path);
             }
            $image = $request->file('image');
            $name = $image->getClientOriginalName();
            $extension = strtolower($image->getClientOriginalExtension());
            
            $fileName = time().$extension;
            if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png' || $extension == 'gif' || $extension == 'svg'){
                //save small size image in the folder
                $image_path = public_path('ProfileImages\thumbnils\\');
                $img = Image::make($image);
                $img->resize(300, 200, function($const){
                    $const->aspectRatio();
                })->save($image_path.$fileName);
                //save orignal image into folder
                $image->move('ProfileImages/', $fileName);
                //save name of image into database
                $user->profile_photo_path = $fileName;
                
            }
        }

        $user->save();

        Session::flash('success', 'User information updated successfully.');
        return redirect()->back();
    }

    public function changePassword(Request $request, $user_id){
        $this->validate($request, [
            'password'=>['required', 'confirmed', 'min: 8']
        ]);
        $user = User::find($user_id);
        $user->password = Hash::make($request->password);
        $user->save();
        Session::flash('success', 'User password changed successfully.');
        return redirect()->back();
    }
    public function changeEmail(Request $request, $user_id){
       
        $this->validate($request, [
            'email' =>'required|email|unique:users'
        ]);
        $user = User::find($user_id);
        $user->email = $request->email;
        $user->save();
        Session::flash('success', 'User email changed successfully.');
        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::find($id);
        // delete all realted posts with comments and files
        $posts = Post::where('user_id', '=', $id)->get();
        if(count($posts) > 0){
            foreach($posts as $post){
                
                // post files
                $files = PostFile::where('post_id', '=', $post->id)->get();
                if(count($files) > 0){
                    foreach($files as $file){
                        
                        if($file->extension == 'jpg' || $file->extension == 'jpeg' ||
                        $file->extension == 'png' || $file->extension == 'gif' || 
                        $file->extension == 'jpg' || $file->extension == 'svg'){
                            unlink("PostFiles/thumbnils/".$file->name);
                            
                            
                        }
                       unlink("PostFiles/".$file->name);
                       $file->delete();
                    }

                }
                //post comments
                $comments = Comment::where('post_id', '=',$id)->get();
                if(count($comments) > 0 ){
                    foreach($comments as $comment){
                        $comment->delete();
                    }
                }
                //delete post
                $post->delete();
            }
        }
        // delete all user's comments
        $user->comments()->delete();
        // delete user created lessons with files, tests and homeworks
        $lessons = Lesson::where('user_id', '=', $id)->get();
        if(count($lessons) > 0){
            foreach($lessons as $lesson){
               
                // delete related tests
                $tests = Test::where('lesson_id', '=', $lesson->id)->get();
                if(count($tests) > 0){
                    foreach($tests as $test){
                        //delete related question
                        $questions = Question::where('test_id', '=', $test->id)->get();
                        foreach($questions as $question){
                            //delete related question's options
                            Question_Option::where('question_id', '=', $question->id)->delete();
                            //delete related test result option
                            TestResult_Option::where('question_id', '=', $question->id)->delete();

                            if($question->image != ''){
                            
                                //delete question image from directory
                                unlink('QuestionImages/thumbnils/'.$question->image);
                                unlink('QuestionImages/'.$question->image);
                                //delete question record from database
                                
                            }
                            $question->delete();
                        }
                        
                        // delete related test result
                        TestResult::where('test_id', '=', $test->id)->delete();
            
                        $test->delete();
                    }
                }
                //delete related homework
                $homeworks = Homework::where('lesson_id', '=',$lesson->id)->get();
                if(count($homeworks) > 0){
                    foreach($homeworks as $homework){
                        // delete homework result send by student.
                        $homework_result = Homework_Result::where('homework_id', '=', $homework->id)->get();
                        if(count($homework_result) > 0){
                            foreach($homework_result as $result){
                                // delete homework file sent by student
                                if($result->homework_file != ''){
                                    // delete it from directory
                                    unlink('StudentsHomeworkFiles/'.$result->homework_file);
                                    
                                }
                                // delete student homework record from database
                                $result->delete();
                            }

                        }
                        //delete homework file if exist.
                        if($homework->file != ''){
                            unlink('HomeworkFiles/'.$homework->file);
                        }
                        $homework->delete();
                    }

                }
                 // delete lesson files
                 $files = LessonFile::where('lesson_id', '=', $lesson->id)->get();
                 if(count($files) > 0){
                     foreach($files as $file){
                             
                        if($file->extension == 'jpg' || $file->extension == 'jpeg' ||
                        $file->extension == 'png' || $file->extension == 'gif' || 
                        $file->extension == 'jpg' || $file->extension == 'svg'){
                            unlink("LessonFiles/thumbnils/".$file->name);
                        }
                        unlink("LessonFiles/".$file->name);
                        $file->delete();

                     }
                 }
                // delete lesson image from directory
                
                if($lesson->image != null){
                    unlink('LessonImages/thumbnils/'.$lesson->image);
                    unlink('LessonImages/'.$lesson->image);
                }
                $lesson->delete();
            }
        }
        // delete user created homework
        $homeworks = Homework::where('user_id', '=', $id)->get();
        if(count($homeworks) > 0 ){
            foreach($homeworks as $homework){
                if($homework->file != null){
                    if($homework->extension == 'jpg' || $homework->extension == 'jpeg' ||
                        $homework->extension == 'png' || $homework->extension == 'gif' || 
                        $homework->extension == 'jpg' || $homework->extension == 'svg'){
                            unlink('HomeworkFiles/thumbnils/'.$homework->file);
                        }
                        unlink('HomeworkFiles/'.$homework->file);
                       
                }
                $homework->delete();
            }
        }
        //delete user homework result
        $homework_results = Homework_Result::where('user_id', '=', $id)->get();
        if(count($homework_results) > 0){
            foreach($homework_results as $Hresult){
                if($Hresult->homework_file != null){
                   
                    unlink('StudentHomeworkFiles/'.$Hresult->file);
                   
                }
                $Hresult->delete();
            }
        }
        // delete user test result
        $test_results = TestResult::where('user_id', '=', $id)->get();
        if(count($test_results) > 0){
            foreach($test_results as $Tresult){
                $Tresult->delete();
            }
        }
        // delete test result option
        $test_result_options = TestResult_Option::where('user_id', '=', $id)->get();
        if(count($test_result_options) > 0 ){
            foreach($test_result_options as $TresultOption){
                $TresultOption->delete();
            }
        }

        // delete user

        if($user->profile_photo_path != ''){
            unlink('ProfileImages/thumbnils/'.$user->profile_photo_path);
            unlink('ProfileImages/'.$user->profile_photo_path);
        }
        $user->delete();
        Session::flash('success', 'User deleted from database successfully.');
        return redirect()->back();
    }
    public function deleteRelated(){
        // DB::transaction(function(){
            
            // delete related posts with files and comments
            
            if(!empty($this->posts()) ){
                foreach($this->posts() as $post){
                    //delete post files
                    if(!empty($post->files()) ){
                        foreach($post->files() as $file){
                            if($file->extension == 'jpg' || $file->extension == 'jpeg' ||
                             $file->extension == 'png' || $file->extension == 'gif' || $file->extension == 'jpg' || $file->extension == 'svg'){
                                 unlink('PostFiles/thumbnils/'.$file->name);
                                 
                             }
                            unlink('PostFiles'.$file->name);
                            $file->delete();
                        }

                    }
                    //delete post comments
                    if(!empty($post->comments()) ){
                        foreach($post->comments() as $comment){
                            $comment->delete();
                        }

                    }
                    $post->delete();
                }

            }
            //delete users comments
            $this->comments()->delete();
            //delete lessons created by this user
            if(!empty($this->lessons()) ){
                foreach($this->lessons() as $lesson){
                    //delete lesson files
                    if(!empty($lesson->files()) ){
                        foreach($lesson->files() as $file){
                            if($file->extension == 'jpg' || $file->extension == 'jpeg' ||
                            $file->extension == 'png' || $file->extension == 'gif' || 
                            $file->extension == 'jpg' || $file->extension == 'svg'){
                                unlink('LessonFiles/thumbnils/'.$file->name);
                            }
                            unlink('LessonFiles/'.$file->name);
                            $file->delete();
                        }

                    }
    
                    // delete related tests
                    
                    if(!empty($lesson->tests()) ){
                        foreach($$lesson->tests() as $test){
                            //delete related question
                            $questions = Question::where('test_id', '=', $test->id)->get();
                            foreach($questions as $question){
                                //delete related question's options
                                Question_Option::where('question_id', '=', $question->id)->delete();
                                //delete related test result option
                                TestResult_Option::where('question_id', '=', $question->id)->delete();
    
                                if($question->image != ''){
                                
                                    //delete question image from directory
                                    unlink('QuestionImages/thumbnils/'.$question->image);
                                    unlink('QuestionImages/'.$question->image);
                                    //delete question record from database
                                    
                                }
                                $question->delete();
                            }
                            
                            // delete related test result
                            TestResult::where('test_id', '=', $test->id)->delete();
                
                            $test->delete();
                        }
                    }
                    //delete related homework
                   
                    if(!empty($lesson->homeworks()) ){
                        foreach($lesson->homeworks() as $homework){
                            // delete homework result send by student.
                            $homework_result = Homework_Result::where('homework_id', '=', $homework->id)->get();
                            if(!empty($homework_result) ){
                                foreach($homework_result as $result){
                                    // delete homework file sent by student
                                    if($result->homework_file != ''){
                                        // delete it from directory
                                        unlink('StudentsHomeworkFiles/'.$result->homework_file);
                                        
                                    }
                                    // delete student homework record from database
                                    $result->delete();
                                }
    
                            }
                            //delete homework file if exist.
                            if($homework->file != ''){
                                unlink('HomeworkFiles/'.$homework->file);
                            }
                            $homework->delete();
                        }
    
                    }
                    // delete lesson image from directory
                    
                    if($lesson->image != null){
                        unlink('LessonImages/thumbnils/'.$lesson->image);
                        unlink('LessonImages/'.$lesson->image);
                    }
                    $lesson->delete();
                }

            }
            //end of deleting lessons

            //delete homeworks created by this user
            if(!empty($this->homeworks()) ){
                foreach($this->homeworks() as $homework){
                    if($homework->file != null){
                        if($homework->extension == 'jpg' || $homework->extension == 'jpeg' ||
                            $homework->extension == 'png' || $homework->extension == 'gif' || 
                            $homework->extension == 'jpg' || $homework->extension == 'svg'){
                                unlink('HomeworkFiles/thumbnils/'.$homework->file);
                            }
                            unlink('HomeworkFiles/'.$homework->file);
                            $homework->delete();
                    }
                }
            }
           // delete related submitted homework
           if(!empty($this->homework_result()) ){
               foreach($this->homework_result() as $result){
                if($result->homework_file != null){
                   
                    unlink('StudentHomeworkFiles/'.$result->file);
                    $result->delete();
                }
               }
           }
            // delete related submitted test result
            if(!empty($this->test_result()) ){
                foreach($this->test_result() as $test_result){
                    $test_result->delete();
                }
            }
            //delete related submitted test options
            if(!empty($this->test_result_options()) ){
                $this->test_result_options()->delete();
            }
            
        // });
    }

    public function login(Request $request){
        $this->validate($request, [
            'email' =>  'required|email',
            'password' => 'required'
        ]);
        $credentials = $request->only('email', 'password');
        if(Auth::attempt($credentials)){
            
            Session::flash('success',  \LaravelLocalization::transroute('message.login_authenticate'));
            return redirect()->intended('/posts');
        }else{
        
            return redirect()->back()->with('error', \LaravelLocalization::transroute('message.login_error'));
        }

        
        
    }
    
   

}
