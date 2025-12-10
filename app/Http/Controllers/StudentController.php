<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SubClass;
use App\Models\BaseClass;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Test;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Homework;
use App\Models\Homework_Result;
use LaravelLocalization;

use Auth;
use Session;

class StudentController extends Controller
{
    //Course Part
    public function index(){
        $user_id  = Auth::user()->id;
        $user = User::find($user_id);
        if($user->utype == "student"){
            $sub_class = SubClass::find($user->class_id);
            $base_class = BaseClass::find($sub_class->base_class_id);
            $subjects = Subject::where('base_class_id', '=', $base_class->id)->get();
        }
        else{
            Session::flash("error", "You're not student, This is student part.");
            return redirect()->back();
        }
        
        
        return view('home.student.subject', compact('subjects', 'sub_class', 'base_class'));
    }
    // Lesson Part
    public function student_lessons($subject_id){
        $subject = Subject::find($subject_id);
        $lessons = Lesson::where('subject_id', '=', $subject_id)->get();
        return view('home.student.lessons', compact('lessons', 'subject'));
    }

    public function lesson_details($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $files = LessonFile::where('lesson_id', '=', $lesson_id)->get();
        return view('home.student.lessonDetails', compact('lesson', 'files'));
    }
  

    public function lesson_fileDownload($file){
        return response()->download('LessonFiles/'.$file);
    }

      //View Lesson video, audio, etc.
      public function viewLessonFile($file_id){
        
        $file = LessonFile::find($file_id);
        return view('home.student.viewLessonFile', compact('file'));
    }
    public function pdfLesson($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $subject_id = $lesson->subject_id;
        $subject = Subject::find($subject_id);
        header('Content-Disposition: attachment; filename = '.$subject->name.'_lesson_'.$lesson_id.'.doc');
        return view('home.student.pdfLesson', compact('lesson'));
    }
    
    //Test Part
    public function lessonTests($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $tests = Test::where('lesson_id', '=', $lesson_id)->get();
        $test_results = TestResult::where('user_id', '=', Auth::user()->id)->get();
        
        
        return view('home.student.tests', compact('lesson', 'tests', 'test_results'));
    }
    public function startTest($test_id){
        $test = Test::find($test_id);
        $questions = Question::where('test_id', '=', $test_id)->get();
        $test_result = TestResult::where('test_id', '=', $test_id)->where('user_id', '=', Auth::user()->id)->count();
        $testResult = TestResult::where('test_id', '=', $test_id)->where('user_id', '=', Auth::user()->id)->first();
        
        return view('home.student.startTest', compact('test', 'questions','test_result', 'testResult'));
    }
    public function storeTest(Request $request, $test_id){
        
        $test = Test::find($test_id);
        $result = 0;
     
        $end_date = date('Y/m/d', strtotime($test->end_date));
        $current_date = date('Y/m/d', strtotime(now()));
        
        $test_exist = TestResult::where('test_id', '=', $test_id)->where('user_id', '=', Auth::user()->id)->count();
        //Check test if not exist
        if($test_exist == 0){
            // check test if not expired
            if($end_date >= $current_date){
                //check if the answers is selected or not.
                if($request->questions != null ){
                    foreach($request->questions as $question_id => $answer_id){
                
                        $question = Question::find($question_id);
                        $option = Question_Option::find($answer_id);
                        //count all correct answers
                        $correct = Question_Option::where('question_id', '=', $question_id)
                        ->where('id', '=', $answer_id)
                        ->where('correct', '=', 1)->count() > 0;
                        // store selected options
                        $testResult_Option = new TestResult_Option;
                        $testResult_Option->user_id = Auth::user()->id;
                        $testResult_Option->question_id = $question_id;
                        $testResult_Option->option_id = $answer_id;
                        $testResult_Option->option_text = $option->question_option;
                        $testResult_Option->correct = $correct;
                        $testResult_Option->save();
                       
                        if($correct){
                            //sum of scores of correct answers
                            $result += $question->score;
                        }
                    }
                }
                
                // store test result
                $test_result = new TestResult;
                $test_result->user_id = Auth::user()->id;
                $test_result->test_id = $test_id;
                $test_result->result = $result;
                $test_result->save();
                
                Session::flash('success', LaravelLocalization::transRoute('message.test_submitted_successfully') );
                return view('home.student.viewResult', compact('test', 'test_result'));
            }
            else{
                Session::flash('error', LaravelLocalization::transRoute('message.test_has_been_expired') );
                return redirect()->back();
            }
        }
        else{
            Session::flash('warning', LaravelLocalization::transRoute('message.test_aleready exist'));
            return redirect()->back();
        }
        
        
    }
    public function student_showResult($test_id, $test_result_id){
        $test = Test::find($test_id);
        $test_result = TestResult::find($test_result_id);
        $questions = Question::where('test_id', '=', $test_id)->get();
        $resultOptions = TestResult_Option::where('user_id', '=', Auth::user()->id)->get();

        return view('home.student.showResult', compact('test', 'test_result', 'questions','resultOptions'));

    }

    // Homework Part
    public function lesson_homework($lesson_id){
        $lesson = Lesson::find($lesson_id);
        $homeworks = Homework::where('lesson_id', '=', $lesson_id)->get();
        $homework_results = Homework_Result::where('user_id', '=', Auth::user()->id)->get();
       
        return view('home.student.homeworks', compact('lesson', 'homeworks', 'homework_results'));
    }
    public function download_homeworkFile($file){
        return response()->download('HomeworkFiles/'.$file);
    }
    public function submit_homework($homework_id){
        $homework = Homework::find($homework_id);
        return view('home.student.submitHomework', compact('homework'));
    }
    public function store_homework(Request $request, $homework_id){
        
        $this->validate($request, [
            'text' => 'required',
            // 'homework_file' => 'nullable|mimes:zip,rar,doc,docx,xls,xlsx,pdf|max:5120|',
        ]);

        $homework = Homework::find($homework_id);
        
        $exist_homework = Homework_Result::where('homework_id', '=', $homework_id)
        ->where('user_id', '=', Auth::user()->id)->count();
        
        // check homework if exist
        if($exist_homework == 0){
            //Check if not expired
            $end_date = date('Y/m/d', strtotime($homework->end_date));
            $current_date = date('Y/m/d', strtotime(now()));
            
            if($end_date >= $current_date){
                $homework_result = new Homework_Result;
                $homework_result->user_id = Auth::user()->id;
                $homework_result->homework_id = $homework_id;
                $homework_result->homework_text = $request->text;
               // File uploading
                if($request->hasFile('homework_file')){
                   
                    $file = $request->file('homework_file');
                
                    $name = $file->getClientOriginalName();
                    $extension = strtolower($file->getClientOriginalExtension());
                    
                    $fileName = $name.'_'.time().'.'.$extension;
                    if($extension == 'zip' || $extension == 'rar' || $extension == 'doc'|| $extension == 'docx' || $extension == 'xls' || $extension == 'xlsx'|| $extension == 'pdf'){
                        
                        //move file to directory
                        $file->move('StudentsHomeworkFiles/', $fileName);
                    
                    // save name of file in the database
                        $homework_result->homework_file = $fileName;
                    }
                    else{
                        Session::flash('error', 'Homework file type must be zip, rar, doc, docx, xls, xlsx or pdf');
                        return redirect()->back();
                    }

                }
        
                $homework_result->save();
                Session::flash('success', "Homework Submitted Successfully.");
            }
            else{
                Session::flash('error', "Homework already expired");
            }
            // End of expired homework block
        }
        else{
            Session::flash('warning', "Homework already submitted.");
        }
        // End of existing homework block

        $lesson_id = $homework->lesson_id;
        $lesson = Lesson::find($lesson_id);
        $homeworks = Homework::where('lesson_id', '=', $lesson_id)->get();
        // return redirect()->back();
        return view('home.student.homeworks', compact('lesson', 'homeworks'));
    
    }
    public function student_showHomeworkResult($homework_id, $result_id){
        $homework = Homework::find($homework_id);
        $homework_result = Homework_Result::find($result_id);
        return view('home.student.showHomeworkResult', compact('homework', 'homework_result'));
    }
}
