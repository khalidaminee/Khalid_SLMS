<?php

namespace App\Http\Controllers;

use App\Models\Homework;
use Illuminate\Http\Request;
use App\Models\School;
use Auth;
use Session;
use Image;

class HomeworkController extends Controller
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
            $homeworks = Homework::where('lesson_id', '=', $filter)->get();
            
        }
        else{
                $homeworks = Homework::all();
        }
        $schools = School::all();
        return view('home.homework.index', compact('homeworks', 'schools'));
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
            'title' => 'required|max:255',
            'description' => 'required',
            'end_date' =>'required|date',
            'file' => 'nullable|max:5120|',
        ]);
        $homework = new Homework;
        $homework->user_id = Auth::user()->id;
        $homework->lesson_id = $request->lesson;
        $homework->title = $request->title;
        $homework->description = $request->description;
        // File uploading
        if($request->hasFile('file')){
           
            $file = $request->file('file');
           
            $name = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            
            $fileName = $name.'_'.time().'.'.$extension;
            if($extension == 'zip' || $extension == 'rar' || $extension == 'doc'|| $extension == 'docx' || $extension == 'xls' || $extension == 'xlsx'|| $extension == 'pdf'){
                
                //move  to directory
                $file->move('HomeworkFiles/', $fileName);
               
               // save name  into  database
                $homework->file = $fileName;
                $homework->extension = $extension;
            }
            else{
                Session::flash('warning', 'Homework file must be zip, rar, doc, docx, xls, xlsx or pdf');
                return redirect()->back();
            }
        }

        $homework->end_date = $request->end_date;
        $homework->save();
        Session::flash('success', "Homework created successfully.");
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Homework  $homework
     * @return \Illuminate\Http\Response
     */
    public function show(Homework $homework)
    {
        //
    }
    public function homework_downloadFile($file){
        return response()->download('HomeworkFiles/'.$file);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Homework  $homework
     * @return \Illuminate\Http\Response
     */
    public function edit($homework_id)
    {
        $homework = Homework::find($homework_id);
        $schools = School::all();
        return view('home.homework.edit', compact('homework', 'schools'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Homework  $homework
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $homework_id)
    {
        $this->validate($request, [
            'lesson' => 'required',
            'title' => 'required|max:255',
            'description' => 'required',
            'end_date' =>'required|date',
            'file' => 'nullable|max:5120|',
            // |mimes:zip,rar,doc,docx,xls,xlsx,pdf
        ]);
        $homework =  Homework::find($homework_id);
        $homework->user_id = Auth::user()->id;
        $homework->lesson_id = $request->lesson;
        $homework->title = $request->title;
        $homework->description = $request->description;
        // File uploading
        if($request->hasFile('file')){
            if($homework->file != null){
               
                unlink('HomeworkFiles/'.$homework->file);
            }
            $file = $request->file('file');
           
            $name = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            
            $fileName = $name.'_'.time().'.'.$extension;
            if($extension == 'zip' || $extension == 'rar' || $extension == 'doc'|| $extension == 'docx' || $extension == 'xls' || $extension == 'xlsx'|| $extension == 'pdf'){
                
                //move file to directory
                $file->move('HomeworkFiles/', $fileName);
               
               // save name of file in the database
                $homework->file = $fileName;
                $homework->extension = $extension;
            }
            else{
                Session::flash('warning', 'Homework file must be zip, rar, doc, docx, xls, xlsx or pdf');
                return redirect()->back();
            }
        }

        $homework->end_date = $request->end_date;
        $homework->save();
        Session::flash('success', "Homework updated successfully.");
        return redirect()->route('homeworks');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Homework  $homework
     * @return \Illuminate\Http\Response
     */
    public function destroy($homework_id)
    {
        $homework = Homework::find($homework_id);
       
        // delete homework result send by student.
        $homework_result = Homework_Result::where('homework_id', '=', $homework_id)->get();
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
        Session::flash('success', "Homework deleted successfully.");
        return redirect()->back();
    }
}
