<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\subject;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Test;
use App\Models\Question;

use App\Models\TestResult;
use App\Models\TestResult_Option;

use App\Models\Homework;
use App\Models\Homework_Result;
use DB;
use Session;


class TeacherController extends Controller
{
    //subject part
    public function courses($teacher_id){
      $teacher = User::find($teacher_id);
      $subjects = DB::table('course_user')->where('user_id', '=', $teacher_id)->get();
      
      return view('home.teacher.subjects', compact('teacher', 'subjects'));
     
    }
    //lesson part
    public function lessons($subject_id){
        $subject = Subject::find($subject_id);
        $lessons = Lesson::where('subject_id', '=', $subject_id)->get();
        return view('home.teacher.lessons', compact('subject', 'lessons'));
    }

    public function lessonDetails($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $files = LessonFile::where('lesson_id', '=', $lesson_id)->get();
        return view('home.teacher.lessonDetails', compact('lesson', 'files'));
    }
    //lesssonTests
    public function lessonTests($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $tests = Test::where('lesson_id', '=', $lesson_id)->get();
        
        return view('home.teacher.lessonTests', compact('lesson', 'tests'));
    }
    //testResults
    public function testResults($test_id){
        $test = Test::find($test_id);
        $testResults = TestResult::where('test_id', '=', $test_id)->get();
       
        return view('home.teacher.testResults', compact('test', 'testResults'));
    }
    // show student submitted test result
    public function showTestResult($test_id, $test_result_id, $user_id){
        $test = Test::find($test_id);
        $test_result = TestResult::find($test_result_id);
        
        $questions = Question::where('test_id', '=', $test_id)->get();
        $resultOptions = TestResult_Option::where('user_id', '=',$user_id)->get();

        return view('home.teacher.showTestResult', compact('test', 'test_result', 'questions','resultOptions'));

    }
    // Lesson Homeworks
    public function lessonHomeworks($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $homeworks = Homework::where('lesson_id', '=', $lesson_id)->get();
        return view('home.teacher.lessonHomeworks', compact('lesson', 'homeworks'));
    }
    public function downloadHomeworkFile($file){
        return response()->download('HomeworkFiles/'.$file);
    }
    public function homeworkResults($homework_id){
        $homework = Homework::find($homework_id);
        $homework_result = Homework_Result::where('homework_id', '=', $homework_id)->get();
        return view('home.teacher.homeworkResults', compact('homework', 'homework_result'));
    }
    public function downloadStudentHomeworkFile($file){
        return response()->download('StudentsHomeworkFiles/'.$file);
    }
    //Assign student's homework score
    public function storeStudentHomeworkScore(Request $request, $homewrok_result_id){
        // $this->validate($request, [
        //     'score' => 'required'
        // ]);
        $homework_result = Homework_Result::find($homewrok_result_id);
        $homework = Homework::find($homework_result->homework_id);
        if($homework->score < $request->score){
            Session::flash('error', "Score exceded from the limit, must not be greater than ".$homework->score.".");
            return redirect()->back();
        }else if($request->score < 0){
            Session::flash('error', "Invalid score!");
            return redirect()->back();
        }
        else{
            $homework_result->score = $request->score;
            $homework_result->save();
            Session::flash('success', 'Score added successfully to homework.');
            return redirect()->back();
        }
    }
}
