<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\BaseClass;
use App\Models\SubClass;
use App\Models\PostFile;
use Auth;
use Image;
use Session;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // for filter
        $filter_school = $request->filter_school;
        $filter_subClass = $request->filter_subClass;
        $search = $request->searchPost;
        if($filter_subClass){
            $posts = Post::where('class_id', '=', $filter_subClass)->orderBy('id', 'desc')->paginate(25);
        }
        elseif($filter_school){
            $posts = Post::where('school_id', '=', $filter_school)->orderBy('id', 'desc')->paginate(25);
        }elseif($search){
            $posts = Post::where('title', 'LIKE', '%'.$search.'%')->orderBy('id', 'desc')->paginate(25);
        }
        else{
            $posts = Post::orderBy('id', 'desc')->paginate(25);
          

        }
        
        $schools = School::all();
        return view('home.post.index', compact('posts', 'schools'));
    }
    public function get_PostBaseClassName(Request $request){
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
    public function get_PostSubClassName(Request $request){
        $base_class_id = $request->id;
        $sub_classes = SubClass::where('base_class_id', '=', $base_class_id)->get();
        
        $x ='';
        foreach($sub_classes as $sub_class){
            $x.='
                <option value="'.$sub_class->id.'">'.$sub_class->name.'</option>
            ';
        }
        return '<option value="">Select Sub Class Name</option>'.$x;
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
            'title' => 'required|max: 200',
            'content' => 'required',
            
        ]);
        $post = new Post;
        $post->user_id = Auth::user()->id;
        $post->school_id = $request->school;
        $post->class_id = $request->subClass;
        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();
        //upload files
        
        if($request->hasfile('files')){
            $this->validate($request, [
                'files' => 'max: 10248',
            ]);
            foreach ($request->file('files') as $key) {
                
                $name = $key->getClientOriginalName();
                $extension = strtolower($key->getClientOriginalExtension());
                
                $fileName = $name.'_'.time().'.'.$extension;
                if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                
                //make thumbnils and resize the image
                    $image_path = public_path('PostFiles\thumbnils\\');
                    
                    $img = Image::make($key);
                    
                    $img->resize(100, 50, function($const){
                        $const->aspectRatio();
                    })->save($image_path.$fileName);
                }
                //store the file
                $key->move('PostFiles/', $fileName);

                //save the file name in database
                $file = new PostFile;
                $file->user_id = Auth::user()->id;
                $file->post_id = $post->id;
                $file->name = $fileName;
                $file->extension = $extension;
                $file->save();
            }
        }
        Session::flash('success', 'Post Created Successfully.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function show(Post $post)
    {
        //
    }
    public function files($post_id)
    {
        $post = Post::find($post_id);
        $files = PostFile::where('post_id', '=', $post_id)->get();

        return view('home.post.files', compact('post', 'files'));
    }
    public function addPostFiles(Request $request, $post_id)
    {
        
        
        $post = Post::find($post_id);
        if(Auth::user()->id == $post->user_id){
            if($request->hasfile('files')){
                $this->validate($request, [
                    'files' => 'max: 10248',
                ]);
                foreach ($request->file('files') as $key) {
                    
                    $name = $key->getClientOriginalName();
                    $extension = strtolower($key->getClientOriginalExtension());
                    
                    $fileName = $name.'_'.time().'.'.$extension;
                    if($extension == 'jpeg' || $extension == 'jpg' || $extension == 'png'|| $extension == 'gif' || $extension == 'svg'){
                    
                    //make thumbnils and resize the image
                        $image_path = public_path('PostFiles\thumbnils\\');
                        
                        $img = Image::make($key);
                        
                        $img->resize(100, 50, function($const){
                            $const->aspectRatio();
                        })->save($image_path.$fileName);
                    }
                    //store the file
                    $key->move('PostFiles/', $fileName);
    
                    //save the file name in database
                    $file = new PostFile;
                    $file->user_id = $post->user_id;
                    $file->post_id = $post_id;
                    $file->name = $fileName;
                    $file->extension = $extension;
                    $file->save();
                }
            }
            Session::flash('success', "File(s) added successfully to post.");
            return redirect()->back();
        }
        else{
            Session::flash('error', "Access Denied!");
            return redirect()->back();
        }
    }

    public function postFileDownload($file)
    {
        return response()->download('PostFiles/'.$file);
    }
    public function deletePostFile($file_id)
    {
        $file = PostFile::find($file_id);
        
        
        if(Auth::user()->id == $file->user_id || Auth::user()->utype == 'admin'){
            if($file->extension == 'jpeg' || $file->extension == 'jpg' || $file->extension == 'png'|| $file->extension == 'gif' || $file->extension == 'svg' ){
                unlink('PostFiles/thumbnils/'.$file->name);
            }
            unlink('PostFiles/'.$file->name);
            $file->delete();
            Session::flash('success', 'File Deleted Successfully.');
            return redirect()->back();
        }
        else{
            Session::flash('error', 'Access Denied!');
            return redirect()->back();
        }
    }
    
    public function viewPostFile($post_id, $file_id){
        $post = Post::find($post_id);
        $file = PostFile::find($file_id);
        return view('home.post.viewPostFile', compact('post', 'file'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $post = Post::find($id);
        if(Auth::user()->id == $post->user_id){
            $schools = School::all();
            return view('home.post.edit', compact('post', 'schools'));
        }
        else{
            Session::flash('error', 'Access Denied!');
            return redirect()->back();
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $post_id)
    {
        
        $this->validate($request, [
            'title' => 'required|max: 200',
            'content' => 'required',
            
        ]);
        $post = Post::find($post_id);
        if(Auth::user()->id == $post->user_id){
            $post->school_id = $request->school;
            $post->class_id = $request->subClass;
            $post->title = $request->title;
            $post->content = $request->content;
            $post->save();
    
            Session::flash('success', 'Post Updated Successfully.');
            return redirect()->route('posts');
            // return redirect()->back();
        }
        else{
            Session::flash('error', 'Access Denied!');
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function destroy($post_id)
    {
        
        $post = Post::find($post_id);
        if(Auth::user()->id == $post->user_id || Auth::user()->utype == 'admin'){
            $files = PostFile::where('post_id', '=', $post_id)->get();
            // Delete Related Files
            if(count($files) != 0){
                foreach($files as $file){
                    if($file->extension == 'jpeg' || $file->extension == 'jpg' || $file->extension == 'png'|| $file->extension == 'gif' || $file->extension == 'svg'){
                        unlink('PostFiles/thumbnils/'.$file->name);
                    }
                    unlink('PostFiles/'.$file->name);
                    $file->delete();
                    }
            }
            // remove comments
            $post->comments()->delete();
            $post->delete();
            Session::flash('success', 'Post Deleted Successfully.');
            return redirect()->back();
            
        }
        else{
            Session::flash('error', 'Access Denied!');
            return redirect()->back();
            
        }

        
    }
}
