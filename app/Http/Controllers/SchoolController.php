<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;
use App\Models\BaseClass;
use App\Models\SubClass;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\Homework;
use App\Models\Homework_Result;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;

use Session;
use DB;


class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $schools = School::all();
        return view('home.school.index', compact('schools'));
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
            'name' => 'required'
        ]);
       $school = new School;
       $school->name = $request->name;
       $school->location = $request->location;
       $school->description = $request->description;
       $school->save();

       Session::flash('success', 'School created successfully.');
       return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\School  $school
     * @return \Illuminate\Http\Response
     */
    public function show(School $school)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\School  $school
     * @return \Illuminate\Http\Response
     */
    public function edit($school_id)
    {
        $school = School::find($school_id);
        return response()->json(['school' => $school]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\School  $school
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $school_id)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);
        $school = School::find($school_id);
        $school->name = $request->name;
        $school->location = $request->location;
        $school->description = $request->description;
        $school->save();

        Session::flash('success', "School information updated successfully.");
        return redirect()->back();

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\School  $school
     * @return \Illuminate\Http\Response
     */
    public function destroy($school_id)
    {
        $school = School::find($school_id);  
        // remove all related base classes
        $base_classes = BaseClass::where('school_id', '=', $school_id)->get();
        if(count($base_classes) > 0){
            foreach($base_classes as $base_class){
                $subjects = Subject::where('base_class_id', '=', $base_class->id)->get();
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
                 $subClasses = SubClass::where('base_class_id', '=', $base_class->id)->get();
                 if(count($subClasses) > 0){

                     foreach($subClasses as $subClass){
                         // detach related user but not remove from database
                         $classUsers = User::where('class_id', '=', $subClass->id)->get();
                         if(count($classUsers) > 0){
                             foreach($classUsers as $user){
                                 $user->class_id = null;
                                 $user->save();
                             }

                         }
                         //delete sub class record  from database
                         $subClass->delete();
                     }
                 }
        
                $base_class->delete();

            }
        }
        // remove all school's users
        $users = User::where('school_id', '=', $school_id)->get();
        if(count($users) > 0 ){
            foreach($users as $user){
                if($user->profile_photo_path != ""){
                    unlink('ProfileImages/thumbnils/'.$user->profile_photo_path);
                    unlink('ProfileImages/'.$user->profile_photo_path);
                }
                $user->delete();
            }
        }
        // remove all school's related posts
        $posts = Post::where('school_id', '=', $school_id)->get();
        if(count($posts) > 0){
            foreach($posts as $post){
                // remove all post files
                $postFiles = PostFile::where('post_id', '=', $post->id)->get();
                if(count($postFiles) > 0){
                    foreach($postFiles as $file){
                        if($file->extension == 'jpeg' || $file->extension == 'jpg' || $file->extension == 'png'|| $file->extension == 'gif' || $file->extension == 'svg'){
                            unlink('PostFiles/thumbnils/'.$file->name);
                        }
                        unlink('PostFiles/'.$file->name);
                        $file->delete();

                    }
                }
                // remove all post's comments
                $post->comments()->delete();
                // $comments = Comment::where('post_id', '=', $post->id)->get();
                // if(count($comments) > 0){
                //     foreach($comments as $comment){
                //         $comment->delete();
                //     }
                // }
            }
        }
        
        $school->delete();
        Session::flash('success', "".$school->name."School deleted successfully with all related data.");
        return redirect()->back();
    }
}
