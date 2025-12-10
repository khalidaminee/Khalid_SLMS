<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\BaseClass;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use Session;
use Auth;
use Image;
use LaravelLocalization;
use Validator;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $filter = $request->filter_lesson;
        // Filter by lesson.
        if($filter){
            $tests = Test::where('lesson_id', '=', $filter)->get();
        }
        else{
                $tests = Test::all();
        }
        
        $schools = School::all();
        return view('home.test.index', compact('tests', 'schools'));
    }

    public function  get_TestBaseClass(Request $request){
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
    public function  get_TestSubject(Request $request){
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
    public function  get_TestLesson(Request $request){
        $subject_id = $request->id;
        $lessons = Lesson::where('subject_id', '=', $subject_id)->get();
        
        $x ='';
        foreach($lessons as $lesson){
            $x.='
                <option value="'.$lesson->id.'">'.$lesson->title.'</option>
            ';
        }
        return '<option value="">Select Lesson</option>'.$x;
    }
    public function  get_Test(Request $request){
        $lesson_id = $request->id;
        $tests = Test::where('lesson_id', '=', $lesson_id)->get();
        
        $x ='';
        foreach($tests as $test){
            $x.='
                <option value="'.$test->id.'">'.$test->name.'</option>
            ';
        }
        return '<option value="">Select Test</option>'.$x;
    }
    public function  get_Question(Request $request){
        $test_id = $request->id;
        $questions = Question::where('test_id', '=', $test_id)->get();
        
        $x ='';
        foreach($questions as $question){
            $x.='
                <option value="'.$question->id.'">'.$question->question.'</option>
            ';
        }
        return '<option value="">Select Question</option>'.$x;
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
            'lesson' => 'required',
            'name' => 'required'
        ]);
        $end_date = date('Y/m/d', strtotime($request->end_date));
        $current_date = date('Y/m/d', strtotime(now()));
        
        if($end_date >= $current_date || $request->end_date == null){
            if($request->duration >= 0 || $request->duration == null){
                $test = new Test;
                $test->lesson_id = $request->lesson;
                $test->name = $request->name;
                $test->description = $request->description;
                $test->end_date = $request->end_date;
                $test->duration = $request->duration;
                $test->save();
                Session::flash('success', 'Test Created Successfully.');
                return redirect()->back();
            }else{
                Session::flash('error', "Invalid value for test duration.");
                return redirect()->back();
            }
        }else{
            Session::flash('error', "Invalid date for end date.");
            return redirect()->back();
        }
       
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Test  $test
     * @return \Illuminate\Http\Response
     */
    public function show($test)
    {
        $test = Test::find($test);
        return view('home.test.show', compact('test'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Test  $test
     * @return \Illuminate\Http\Response
     */
    public function edit($test_id)
    {
        $test = Test::find($test_id);
        $schools = School::all();
        return view('home.test.edit', compact('test', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Test  $test
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$test)
    {
        $this->validate($request, [
            'lesson' => 'required',
            'name' => 'required'
        ]);
        $end_date = date('Y/m/d', strtotime($request->end_date));
        $current_date = date('Y/m/d', strtotime(now()));
        
        if($end_date >= $current_date || $request->end_date == null){
            if($request->duration >= 0 || $request->duration == null){
                $test =  Test::find($test);
                $test->lesson_id = $request->lesson;
                $test->name = $request->name;
                $test->description = $request->description;
                $test->end_date = $request->end_date;
                $test->duration = $request->duration;
                $test->save();
                Session::flash('success', 'Test Updated Successfully.');
                return redirect()->route('tests');
            }else{
                Session::flash('error', "Invalid value for duration.");
                return redirect()->back();
            }
        }else{
            Session::flash('error', "Invalid date for end date.");
            return redirect()->back();
        } 
        
    }

    public function questions($test_id){
        $test = Test::find($test_id);

        return view('home.test.questions', compact('test'));
    }
    
    /**
     * This will store all questions of test
     *
     * @param  mixed $test_id
     * @param  mixed $request
     * @return void
     */
    public function storeQuestions($test_id, Request $request){
       
        $test = Test::find($test_id);
       
        $questions = $request->questions;
        $end_date = date('Y/m/d', strtotime($test->end_date));
        $current_date = date('Y/m/d', strtotime(now()));
        // check that, test is not expired.
        if($end_date >= $current_date){
                // check if test result exist 
                $results = TestResult::where('test_id', '=', $test->id)->get();
                if(!(count($results) > 0)){
                    // // if some one send test result remove it to send it agian.
                    // $results = TestResult::where('test_id', '=', $test->id)->get();
                    // if(count($results) > 0){
                    //     foreach($results as $result){
                    //         $result->delete();
                    //     }
                    // }
                    // // remove test result options
                    // $questions = Question::where('test_id', '=', $test_id)->get();
                    // if(count($questions)> 0){
                    //     foreach($questions as $question){
                    //         $result_options = TestResult_Option::where('question_id', '=', $question->id)->get();
                    //         if(count($result_options) > 0){
                    //             foreach($result_options as $result_option){
                    //                 $result_option->delete();
                    //             }
                    //         }
                    //     }
                    // }
                    // add questions part
                    if($questions != null){
                            foreach($questions as $question){
                             
                                if($question['question'] != ""){
                                    $q = new Question;
                                    $q->test_id = $test_id;
                                    $q->question = $question['question'];
                                    $q->score = $question['score'];
                                    
                                    //  Image Uploading
                                   
                                    if(!empty($question['image'])){
                                        $image = $question['image'];
                                       
                                        $name = $image->getClientOriginalName();
                                        
                                        $extension = strtolower($image->getClientOriginalExtension());
                                        
                                        $fileName = $name.'_'.time().'.'.$extension;
                                        
                                        if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                                            // $img = Image::make(public_path('QuestionImages\thumbnils\\'))->resize(200, 150)->insert('public/watermark.png');
                                        //make thumbnils and resize the image
                                            // Open an image file
                                            $image_path = public_path('QuestionImages\thumbnils\\');
                                           
                                            $img = Image::make($image);
                                            /// now you are able to resize the instance
                                            $img->resize(200, 150, function($const){
                                                $const->aspectRatio();
                                            })->save($image_path.$fileName);
                                            //move origanle image to directory
                                            $image->move('QuestionImages/', $fileName);
                                        // save name of image in the database
                                            $q->image = $fileName;
                                        }
                                        else{
                                            Session::flash('warning', 'Subject image must be jpeg, jpg, png, svg or gif');
                                            return redirect()->back();
                                        }
                                    }
                                    $q->save();
                                   
                
                                }else{
                                    Session::flash('error', "You missed fillable input of question.");
                                    return redirect()->back();
                                }
                               
                            }
                            Session::flash('success', 'questions added successfully to test.');
                            return redirect()->route('tests');
            
                    }else{
                        Session::flash('error', "You sent null value of questions");
                        return redirect()->back();
                    }

                }

                else {
                    Session::flash('error', "Test result exist, kindly create another test.");
                    return redirect()->back();
                }
            }
            else{
                Session::flash('error', LaravelLocalization::transRoute('message.test_has_been_expired') );
                return redirect()->back();
            }
            
        return redirect()->back();
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Test  $test
     * @return \Illuminate\Http\Response
     */
    public function destroy($test_id)
    {
        $test = Test::find($test_id);
      
        //delete related questions
        $questions = Question::where('test_id', '=', $test_id)->get();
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
        TestResult::where('test_id', '=', $test_id)->delete();

         
        $test->delete();
        Session::flash('success', 'Test Deleted Successfully.');
        return redirect()->back();

    }
}
