<?php

namespace App\Http\Controllers;

use App\Models\Question_Option;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\BaseClass;
use App\Models\Subject;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Question;
use Session;

class QuestionOptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $filter = $request->filter_question;
        // Filter by test.
        if($filter){
            $options = Question_Option::where('question_id', '=', $filter)->get();
        }
        else{
            $options = Question_Option::all();
        }
        $schools = School::all();
        return view('home.options.index', compact('options', 'schools'));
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
        $question = Question::find($request->question);
        $test = Test::find($question->test_id);
       
        
        // check test expiration.
        $end_date = date('Y/m/d', strtotime($test->end_date));
        $current_date = date('Y/m/d', strtotime(now()));

        if($end_date >= $current_date){
            // check if test result exist 
            $results = TestResult::where('test_id', '=', $test->id)->get();
            if(!(count($results) > 0)){

                $this->validate($request, [
                    'question' => 'required',
                    'option' => 'required',
                    'correct' => 'required'
                ]);
                $option = new Question_Option;
                $option->question_id = $request->question;
                $option->question_option = $request->option;
                $option->correct = $request->correct;
                $option->save();
                Session::flash('success', 'Option Created Successfully.');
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

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\QuestionOption  $questionOption
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $option = Question_Option::find($id);
        return view('home.options.show', compact('option'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\QuestionOption  $questionOption
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $option = Question_Option::find($id);
        $schools = School::all();
        return view('home.options.edit', compact('option', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\QuestionOption  $questionOption
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $question = Question::find($request->question);
        $test = Test::find($question->test_id);
       
        
        // check test expiration.
        $end_date = date('Y/m/d', strtotime($test->end_date));
        $current_date = date('Y/m/d', strtotime(now()));

        if($end_date >= $current_date){
            // check if test result exist 
            $results = TestResult::where('test_id', '=', $test->id)->get();
            if(!(count($results) > 0)){
                $this->validate($request, [
                    'question' => 'required',
                    'option' => 'required',
                    'correct' => 'required'
                ]);
                $option = Question_Option::find($id);
                $option->question_id = $request->question;
                $option->question_option = $request->option;
                $option->correct = $request->correct;
                $option->save();
                Session::flash('success', 'Option Updated Successfully.');
                return redirect()->route('options');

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

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\QuestionOption  $questionOption
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $option = Question_Option::find($id);
        $resultOption = TestResult_Option::where('option_id', '=', $id)->get();
        if(count($resultOption) > 0){
            $resultOption->delete();
        }
        $option->delete();
        Session::flash('success', 'Option Deleted Successfully.');
        return redirect()->back();
    }
}
