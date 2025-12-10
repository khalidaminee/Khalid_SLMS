<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\BaseClass;
use App\Models\User;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\Homework;
use App\Models\Homework_Result;
use Session;
use Image;
use DB;


class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // filter data
        $base_class_id = $request->baseClass;
        
        //search
        $search = $request->search;
      
        if($base_class_id){
            $subjects = Subject::where('base_class_id', '=', $base_class_id)->orderBy('id','desc')->paginate(25);
        }
        elseif($search){
            $subjects = Subject::where('name', 'LIKE', '%'.$search.'%')
            ->orWhere('slug', 'LIKE', '%'.$search.'%')
            ->orWhere('description', 'LIKE', '%'.$search.'%')
            ->orWhere('id', '=', $search)->orderBy('id','desc')->paginate(25);
            
        }
        else{
            $subjects = Subject::orderBy('id','desc')->paginate(25);
        }
        $schools = School::all();
        return view('home.subject.index', compact('subjects', 'schools'));
    }

    public function get_subjectBaseClass(Request $request){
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
            'name' => 'required|max:255',
            'slug' => 'required|alpha_dash|min: 5|max: 255|unique:subjects,slug',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048|'

        ]);
        $subject = new Subject;
        $subject->base_class_id = $request->base_class;
        $subject->name = $request->name;
        $subject->slug = $request->slug;
        $subject->description = $request->description;
        // Image Uploading
       
        if($request->hasFile('image')){
           
            $image = $request->file('image');
           
            $name = $image->getClientOriginalName();
            $extension = strtolower($image->getClientOriginalExtension());
            
            $fileName = time().'.'.$extension;
            if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                
               //make thumbnils and resize the image
                $image_path = public_path('SubjectImages\thumbnils\\');
                
                $img = Image::make($image);
                
                $img->resize(200, 150, function($const){
                    $const->aspectRatio();
                })->save($image_path.$fileName);
                //move origanle image to directory
                $image->move('SubjectImages/', $fileName);
               // save name of image in the database
                $subject->image = $fileName;
            }
            else{
                Session::flash('warning', 'Subject image must be jpeg, jpg, png, svg or gif');
                return redirect()->back();
            }
        }

        // Upload Text Book
        if($request->hasFile('context_book')){
            $file = $request->file('context_book');
            $name = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            
            $fileName = time().'.'.$extension;
            // check file extension
            if($extension == 'pdf' || $extension == 'doc' || $extension == 'docx'){
                //move to directory
                $file->move('SubjectTextBooks/', $fileName);
                //save name of file in the database
                $subject->context_book = $fileName;
            }
            else{
                Session::flash('warning', 'Text book must be type of doc, docx or pdf');
                return redirect()->back();
            }
        }
        
        $subject->save();
        Session::flash('success', 'Subject created successfully.');
        return redirect()->back();

    }

    public function download_context_book($file_name)
    {
        return response()->download('SubjectTextBooks/'.$file_name);
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function show(Subject $subject)
    {
        //
    }

  
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function edit($subject_id)
    {
        $subject = Subject::find($subject_id);
        $schools = School::all();
        return view('home.subject.edit', compact('subject', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $subject_id)
    {
        $subject = Subject::find($subject_id);
      
        if($request->input('slug') == $subject->slug){
            $this->validate($request, array(
                'base_class' => 'required',
                'name' => 'required|max:255',
                'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048|'

               
           ));
       }
        else {
            $this->validate($request, array(
                'base_class' => 'required',
                'name' => 'required|max:255',
                'slug' => 'required|alpha_dash|min: 5|max: 255|unique:subjects,slug',
                'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048|'

            ));
      }
       
        $subject->base_class_id = $request->base_class;
        $subject->name = $request->name;
        $subject->slug = $request->slug;
        $subject->description = $request->description;
        // Image Uploading
       
        if($request->hasFile('image')){
           if($subject->image != null){
               unlink('SubjectImages/thumbnils/'.$subject->image);
               unlink('SubjectImages/'.$subject->image);

           }

            $image = $request->file('image');
           
            $name = $image->getClientOriginalName();
            $extension = strtolower($image->getClientOriginalExtension());
            
            $fileName = time().'.'.$extension;
            if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                
               //make thumbnils and resize the image
                $image_path = public_path('SubjectImages\thumbnils\\');
                
                $img = Image::make($image);
                
                $img->resize(200, 150, function($const){
                    $const->aspectRatio();
                })->save($image_path.$fileName);
                //move origanle image to directory
                $image->move('SubjectImages/', $fileName);
               // save name of image in the database
                $subject->image = $fileName;
            }
            else{
                Session::flash('warning', 'Subject image must be jpeg, jpg, png, svg or gif');
                return redirect()->back();
            }
        }

         // Upload Text Book
         if($request->hasFile('context_book')){
            if($subject->context_book != null){
                unlink('SubjectTextBooks/'.$subject->context_book);
 
            }
            $file = $request->file('context_book');
            $name = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            
            $fileName = time().'.'.$extension;
            // check file extension
            if($extension == 'pdf' || $extension == 'doc' || $extension == 'docx'){
                //move to directory
                $file->move('SubjectTextBooks/', $fileName);
                //save name of file in the database
                $subject->context_book = $fileName;
            }
            else{
                Session::flash('warning', 'Text book must be type of doc, docx or pdf');
                return redirect()->back();
            }
        }

        
        $subject->save();
        Session::flash('success', 'Subject updated successfully.');
        return redirect()->route('subjects');


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Http\Response
     */
    public function destroy($subject_id)
    {
        $subject = Subject::find($subject_id);
        // revome user relationship from subject 
        DB::table('course_user')->where('subject_id', '=', $subject_id)->delete();
        // delete all related lessons of subject
        $lessons = Lesson::where('subject_id', '=', $subject_id)->get();
        foreach($lessons as $lesson){
            // delete lesson files
            $files = LessonFile::where('lesson_id', '=', $lesson->id)->get();
            if(count($files)){
                foreach($files as $file){
                    // delete from directory
                
                    if($file->extension == 'jpeg' || $file->extension == 'jpg' || $file->extension == 'png' || $file->extension == 'svg' || $file->extension == 'gif'){
                        unlink('LessonFiles/thumbnils/'.$file->name);
                    }
                    unlink('LessonFiles/'.$file->name);
                    
                    // delete from database
                    $file->delete();
    
                }

            }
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
            $homeworks = Homework::where('lesson_id', '=', $lesson->id)->get();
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

           // delete lesson image from directory
           if($lesson->image != null){
            unlink('LessonImages/thumbnils/'.$lesson->image);
            unlink('LessonImages/'.$lesson->image);
            }
           
           $lesson->delete();

        }

        // delete subject image if exist.
        if($subject->image != ''){
            unlink('SubjectImages/'.$subject->image);
            unlink('SubjectImages/thumbnils/'.$subject->image);
        }
        
        $subject->delete();
        Session::flash('success', 'Subject deleted successfully.');
        return redirect()->back();
    }


    // Teacher Part
    public function Subject_Teachers($subject_id){
        $subject = Subject::find($subject_id);
       
        $schools = School::all();
        $teachers = DB::table('course_user')->where('subject_id', '=', $subject_id)->get();
        
        $users = User::where('utype', 'LIKE', 'teacher')->get();
        return view('home.subject.teachers', compact('subject', 'schools','users', 'teachers'));
    }

    
    public function get_subjectTeacher(Request $request){
        $school_id = $request->id;
        $subjectTeachers = User::where('school_id', '=', $school_id)->where('utype', 'LIKE', 'teacher')->get();
        
        $x ='';
        foreach($subjectTeachers as $subjectTeacher){
            $x.='
                <option value="'.$subjectTeacher->id.'">'.$subjectTeacher->name.'</option>
            ';
        }
        return '<option value="">Select Teacher Name</option>'.$x;
    }

    public function storeTeacher(Request $request, $subject_id){
        $this->validate($request, [
            'teacher' => 'required',
        ]);
        $subject = Subject::find($subject_id);
        $base_class = BaseClass::find($subject->base_class_id);
        $subject_school_id = $base_class->school_id;

        $teacher = User::find($request->teacher);
        $teacher_school_id = $teacher->school_id;
        $exist = DB::table('course_user')->where('user_id', '=', $request->teacher)
                                        ->where('subject_id', '=', $subject_id)->count();
        
        
        // Check teacher school match with subject school
        if($subject_school_id == $teacher_school_id){
            if($exist == 0){
                DB::table('course_user')->insert([
                    'user_id' =>$request->teacher,
                    'subject_id' => $subject_id,
                    'created_at'=> date(now()),
                    'updated_at' => date(now()),
        
                ]);
                Session::flash('success', 'Teacher added successfully to subject');
            }
            else{
                Session::flash('warning', 'Teacher already exist in this list.');
            }
        }
        else{
            Session::flash('warning', "Teacher school does not match.");
        }
        return redirect()->back();
    }
    public function deleteTeacher($teacher_id, $subject_id){
       
        $course_teacher = DB::table('course_user')
        ->where('user_id', '=', $teacher_id)
        ->where('subject_id','=', $subject_id)->delete();
        
        Session::flash('success', 'Teacher Successfully Removed From Subject.');
        
        return redirect()->back();
    } 
    
}
