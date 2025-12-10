<?php

namespace App\Http\Controllers;

use App\Models\BaseClass;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\SubClass;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\Homework;
use App\Models\Homework_Result;
use App\Models\User;


use Session;
use DB;


class BaseClassController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $base_classes = BaseClass::all();
        $schools = School::all();
        return view('home.base_class.index', compact('base_classes', 'schools'));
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
            'name' => 'required',
            'school' => 'required'
        ]);
        $base_class = new BaseClass;
        $base_class->school_id = $request->school;
        $base_class->name = $request->name;
        $base_class->description = $request->description;
        $base_class->save();
        Session::flash('success', 'Base Class Created Successfully.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BaseClass  $baseClass
     * @return \Illuminate\Http\Response
     */
    public function show(BaseClass $baseClass)
    {
        //
    }
    
    public function books($class_id){
        $base_class = BaseClass::find($class_id);
        $subjects = Subject::where('base_class_id', '=', $class_id)->get();

        return view('home.base_class.subjects', compact('base_class', 'subjects'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BaseClass  $baseClass
     * @return \Illuminate\Http\Response
     */
    public function edit($base_class_id)
    {
        $base_class = BaseClass::find($base_class_id);
        $schools = School::all();
        return view('home.base_class.edit', compact('base_class', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BaseClass  $baseClass
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $base_class_id)
    {
        $this->validate($request, [
            'school' => 'required',
            'name' => 'required'
        ]);
        
        $base_class = BaseClass::find($base_class_id);
        
        $base_class->school_id = $request->school;
        $base_class->name = $request->name;
        $base_class->description = $request->description;
        $base_class->save();
        Session::flash('success', 'Base Class information updated successfully.');
        
        return redirect()->route('base_classes');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BaseClass  $baseClass
     * @return \Illuminate\Http\Response
     */
    public function destroy($baseClass_id)
    {
        $base_class = BaseClass::find($baseClass_id);
        
        $subjects = Subject::where('base_class_id', '=', $baseClass_id)->get();
        if(count($subjects) > 0){
            foreach($subjects as $subject){
                // revome user relationship from subject 
                DB::table('course_user')->where('subject_id', '=', $subject->id)->delete();
                // delete all related lessons of subject
                $lessons = Lesson::where('subject_id', '=', $subject->id)->get();
                if(count($lessons) > 0){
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
                                if(count($questions) > 0){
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

                }
        
                // delete subject image if exist.
                if($subject->image != ''){
                    unlink('SubjectImages/'.$subject->image);
                    unlink('SubjectImages/thumbnils/'.$subject->image);
                }
                
                
                
                $subject->delete();
    
            }

        }
        // delete related sub classes
        $subClasses = SubClass::where('base_class_id', '=', $baseClass_id)->get();
        if(count($subClasses) > 0){
            foreach($subClasses as $subClass){
                // detach related user but not remove from database
                $users = User::where('class_id', '=', $subClass->id)->get();
                foreach($users as $user){
                    $user->class_id = null;
                    $user->save();
                }
                //delete sub class record  from database
                $subClass->delete();
            }

        }

        $base_class->delete();
        Session::flash('success', 'BaseClass has been successfylly deleted.');
        return redirect()->back();
    }
}
