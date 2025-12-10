<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\BaseClass;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Question_Option;
use Session;
use Image;
use LaravelLocalization;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $filter = $request->filter_test;
        // Filter by test.
        if($filter){
            $questions = Question::where('test_id', '=', $filter)->get();
        }
        else{
            $questions = Question::all();
        }
        $schools = School::all();
        return view('home.question.index', compact('questions', 'schools'));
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
        $test = Test::find($request->test);
        
        // check that, test is not expired.
        $end_date = date('Y/m/d', strtotime($test->end_date));
        $current_date = date('Y/m/d', strtotime(now()));
        
        if($end_date >= $current_date){
                 // check if test result exist 
                 $results = TestResult::where('test_id', '=', $test->id)->get();
                 if(!(count($results) > 0)){
                     $this->validate($request, [
                         'test' => 'required',
                         'question' => 'required',
                         'score' => 'required',
                         'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048|'
                     ]);
             
                     $question = new Question;
                     $question->test_id = $request->test;
                     $question->question = $request->question;
                     $question->score = $request->score;
                     // Image Uploading
                    
                     if($request->hasFile('image')){
                         $image = $request->file('image');
                         $name = $image->getClientOriginalName();
                         $extension = strtolower($image->getClientOriginalExtension());
                         
                         $fileName = $name.'_'.time().'.'.$extension;
                         if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                             
                            //make thumbnils and resize the image
                             $image_path = public_path('QuestionImages\thumbnils\\');
                             
                             $img = Image::make($image);
                             
                             $img->resize(200, 150, function($const){
                                 $const->aspectRatio();
                             })->save($image_path.$fileName);
                             //move origanle image to directory
                             $image->move('QuestionImages/', $fileName);
                            // save name of image in the database
                             $question->image = $fileName;
                         }
                         else{
                             Session::flash('warning', 'Subject image must be jpeg, jpg, png, svg or gif');
                         }
                     }
                     $question->save();
                     Session::flash('success', "Question Created Successfully.");
                     return redirect()->back();

                 }
                else{
                    Session::flash('error', "Test result exist, kindly create another test.");
                    return redirect()->back();
                }
                
            }else{
                Session::flash('error', LaravelLocalization::transRoute('message.test_has_been_expired') );
                return redirect()->back();
            }
            return redirect()->back();
    }
    // show option's form of a question.
    public function question_options($id){
        $question = Question::find($id);
        
        return view('home.question.addOptions', compact('question'));
    }
    // store upto 4 options to a question.
    public function store_options(Request $request, $question_id){
        
        for($i=1; $i < 5; $i++){
            $option = $request->input('option_'.$i);
            if($option != ''){
                $question_option = new Question_Option;
                $question_option->question_id = $question_id;
                $question_option->question_option = $option;
                $question_option->correct = $request->input('correct_'.$i);
                $question_option->save();
                // Question_Option::create([
                //     'question_id' => $question_id,
                //     'question_option' => $option,
                //     'correct' => $request->input('correct_'.$i)
                // ]);
            }
            
           
        }
        Session::flash('success', 'Options Created Successfully.');
        return redirect()->route('questions');
       
        
    }
    // Add options to a question.
    public function addOptions($question_id, Request $request){
       $question = Question::find($question_id);
       $test = Test::find($question->test_id);
       $end_date = date('Y/m/d', strtotime($test->end_date));
       $current_date = date('Y/m/d', strtotime(now()));
       
        $options = $request->questionOptions;
       // check that, test is not expired.
       if($end_date >= $current_date){
            // check if test result exist 
            $results = TestResult::where('test_id', '=', $test->id)->get();
            if(!(count($results) > 0)){
                if($options != null){
                    foreach($options as $option){
                       
                       if($option['option'] != ''){
                           $question_option = new Question_Option;
                           $question_option->question_id = $question_id;
                           $question_option->question_option = $option['option'];
                           $question_option->correct = $option['correct'];
                           $question_option->save();
                          
                       }else{
                           Session::flash('error', "You missed fillable input of options.");
                           return redirect()->back();
                       }
                        
                    }
                    Session::flash('success', "Question's options added successfully.");
                    return redirect()->route('questions');
                }
                else{
                    Session::flash('error', 'You sent null value of options for this question.');
                    return redirect()->back();
                }

            }else{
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
     * Display the specified resource.
     *
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function show($question_id)
    {
        $question = Question::find($question_id);
        return view('home.question.show', compact('question'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function edit($question_id)
    {
        $question = Question::find($question_id);
        $schools = School::all();
        return view('home.question.edit', compact('question', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $question_id)
    {
        $test = Test::find($request->test);
       
        
        // check that, test is not expired.
        $end_date = date('Y/m/d', strtotime($test->end_date));
        $current_date = date('Y/m/d', strtotime(now()));
        
        if($end_date >= $current_date){
            // check if test result exist 
            $results = TestResult::where('test_id', '=', $test->id)->get();
            if(!(count($results) > 0)){
                $this->validate($request, [
                    'test' => 'required',
                    'question' => 'required',
                    'score' => 'required'
                ]);
                $question = Question::find($question_id);
                $question->test_id = $request->test;
                $question->question = $request->question;
                $question->score = $request->score;
                // Image Uploading
                
                if($request->hasFile('image')){
                    if($question->image != null){
                        unlink('QuestionImages/thumbnils/'.$question->image);
                        unlink('QuestionImages/'.$question->image);
                    }
                    $image = $request->file('image');
                    $name = $image->getClientOriginalName();
                    $extension = strtolower($image->getClientOriginalExtension());
                    
                    $fileName = $name.'_'.time().'.'.$extension;
                    if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                        
                        //make thumbnils and resize the image
                        $image_path = public_path('QuestionImages\thumbnils\\');
                        
                        $img = Image::make($image);
                        
                        $img->resize(200, 150, function($const){
                            $const->aspectRatio();
                        })->save($image_path.$fileName);
                        //move origanle image to directory
                        $image->move('QuestionImages/', $fileName);
                        // save name of image in the database
                        $question->image = $fileName;
                    }
                    else{
                        Session::flash('warning', 'Subject image must be jpeg, jpg, png, svg or gif');
                    }
                }
                $question->save();
                Session::flash('success', "Question Updated Successfully.");
                return redirect()->route('questions');

            }

            else{
                Session::flash('error', "Test result exist, kindly create another test." );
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
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function destroy($question_id)
    {
        $question = Question::find($question_id);
    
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
        Session::flash('success', 'Question Deleted Successfully.');
        return redirect()->back();
    }
}
