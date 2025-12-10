<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\BaseClass;
use App\Models\Subject;
use App\Models\LessonFile;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\Homework;
use App\Models\Homework_Result;
use Auth;
use Image;
use Session;


class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $filter = $request->filter_subject;
        // Filter by subject.
        if($filter){

            $lessons = Lesson::where('subject_id', '=', $filter)->orderBy('id', 'desc')->get();
            
        }
        else{
            $lessons = Lesson::orderBy('id', 'desc')->get();
        }
        
        
        $schools = School::all();
        return view('home.lesson.index', compact('lessons', 'schools'));
    }

    public function  get_LessonBaseClass(Request $request){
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
    public function  get_LessonSubject(Request $request){
        $base_class_id = $request->id;
        $subjects = Subject::where('base_class_id', '=', $base_class_id)->get();
        
        $x ='';
        foreach($subjects as $subject){
            $x.='
                <option value="'.$subject->id.'">'.$subject->name.'</option>
            ';
        }
        return '<option value="">Select Subject </option>'.$x;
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
            'subject' => 'required',
            'title' => 'required|max:255',
            'full_text' => 'required',
            'page' => 'required',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048|',

        ]);
        $lesson = new Lesson;
        $lesson->user_id = Auth::user()->id;
        $lesson->subject_id = $request->subject;
        $lesson->title = $request->title;
        $lesson->full_text = $request->full_text;
        $lesson->page = $request->page;
        $lesson->start_date = $request->start_date;
          // Image Uploading
       
          if($request->hasFile('image')){
           
            $image = $request->file('image');
           
            $name = $image->getClientOriginalName();
            $extension = strtolower($image->getClientOriginalExtension());
            
            $fileName = time().'.'.$extension;
            if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                
               //make thumbnils and resize the image
                $image_path = public_path('LessonImages\thumbnils\\');
                
                $img = Image::make($image);
                
                $img->resize(200, 150, function($const){
                    $const->aspectRatio();
                })->save($image_path.$fileName);
                //move origanle image to directory
                $image->move('LessonImages/', $fileName);
               // save name of image in the database
                $lesson->image = $fileName;
            }
            else{
                Session::flash('warning', 'Lesson image must be jpeg, jpg, png, svg or gif');
            }
        }
        $lesson->save();
        Session::flash('success', 'Lesson created successfully.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function show($lesson)
    {
        $lesson = Lesson::find($lesson);
        return view('home.lesson.show', compact('lesson'));
    }
    // Display Lesson Files
    public function files($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $files = LessonFile::where('lesson_id', '=', $lesson_id)->get();
        return view('home.lesson.files', compact('lesson', 'files'));
    }

    public function addFiles(Request $request, $lesson_id){
        $this->validate($request, [
            'files' => 'required|max:100000',
            
        ]);
      
        if($request->hasfile('files')){
            foreach ($request->file('files') as $key) {
                
                $name = $key->getClientOriginalName();
                $extension = strtolower($key->getClientOriginalExtension());
                
                $fileName = $name.'_'.time().'.'.$extension;
                if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                    $this->validate($request, [
                        'files' => 'required|max:5000',
                    ]);
                //make thumbnils and resize the image
                    $image_path = public_path('LessonFiles\thumbnils\\');
                    
                    $img = Image::make($key);
                    
                    $img->resize(100, 50, function($const){
                        $const->aspectRatio();
                    })->save($image_path.$fileName);
                }
                $this->validate($request, [
                    'files' => 'required|max:50000',
                ]);
                //store the file
                $key->move('LessonFiles/', $fileName);

                //save the file name in database
                $file = new LessonFile;
                $file->lesson_id = $lesson_id;
                $file->name = $fileName;
                $file->extension = $extension;
                $file->save();
            }
        }
        Session::flash('success', 'File added successsfully to lesson.');
        return redirect()->back();
    }

    public function downloadFile($file){
        return response()->download('LessonFiles/'.$file);
    }

    //View Lesson video, audio, etc.
      public function viewLessonFile($file_id){
        
        $file = LessonFile::find($file_id);
        return view('home.lesson.viewLessonFile', compact('file'));
    }
    public function deleteFile($file_id){
        $file = LessonFile::find($file_id);
        if($file->name != null){
            if($file->extension == 'jpeg' || $file->extension == 'jpg' || $file->extension == 'png' || $file->extension == 'svg' || $file->extension == 'gif'){
                unlink('LessonFiles/thumbnils/'.$file->name);
            }
            unlink('LessonFiles/'.$file->name);
        }
        $file->delete();
        Session::flash('success', 'File Deleted Successfully.');
        return redirect()->back();
        
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function edit($lesson)
    {
        $lesson = Lesson::find($lesson);
        $schools = School::all();
        return view('home.lesson.edit', compact('lesson', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$lesson)
    {
        $this->validate($request, [
            'subject' => 'required',
            'title' => 'required|max:255',
            'full_text' => 'required',
            'page' => 'required',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048|',

        ]);
        $lesson = Lesson::find($lesson);
        $lesson->user_id = Auth::user()->id;
        $lesson->subject_id = $request->subject;
        $lesson->title = $request->title;
        $lesson->full_text = $request->full_text;
        $lesson->page = $request->page;
        $lesson->start_date = $request->start_date;
          // Image Uploading
       
          if($request->hasFile('image')){
            if($lesson->image != null){
                unlink('LessonImages/thumbnils/'.$lesson->image);
                unlink('LessonImages/'.$lesson->image);
            }
            $image = $request->file('image');
           
            $name = $image->getClientOriginalName();
            $extension = strtolower($image->getClientOriginalExtension());
            
            $fileName = time().'.'.$extension;
            if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                
               //make thumbnils and resize the image
                $image_path = public_path('LessonImages\thumbnils\\');
                
                $img = Image::make($image);
                
                $img->resize(200, 150, function($const){
                    $const->aspectRatio();
                })->save($image_path.$fileName);
                //move origanle image to directory
                $image->move('LessonImages/', $fileName);
               // save name of image in the database
                $lesson->image = $fileName;
            }
            else{
                Session::flash('warning', 'Lesson image must be jpeg, jpg, png, svg or gif');
            }
        }
        $lesson->save();
        Session::flash('success', 'Lesson updated successfully.');
        return redirect()->route('lessons');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function destroy($lesson_id)
    {
        if(Auth::user()->utype == "admin"){
            $lesson = Lesson::find($lesson_id);
            
            // delete lesson files
            $files = LessonFile::where('lesson_id', '=', $lesson_id)->get();
            
            if(count($files) > 0){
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
            $tests = Test::where('lesson_id', '=', $lesson_id)->get();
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
            $homeworks = Homework::where('lesson_id', '=',$lesson_id)->get();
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
    
            Session::flash('success', 'Lesson deleted successfully.');
            return redirect()->back();

        }else{
            Session::flash('error', 'Your are not authorized to this area.');
            return redirect()->back();
        }
    }
   
}
