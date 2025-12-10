<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Post;

use Auth;
use Session;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($post_id)
    {
        $post = Post::find($post_id);
        $comments = Comment::where('post_id', '=', $post_id)->orderBy('id', 'desc')->paginate(10);
        return view('home.comment.index', compact('post', 'comments'));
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
    public function store(Request $request, $post_id)
    {
        $this->validate($request, [
            'comment' => 'required'
        ]);
        $comment = new Comment;
        $comment->user_id = Auth::user()->id;
        $comment->post_id = $post_id;
        $comment->comment = $request->comment;
        $comment->save();
        Session::flash('success', 'Comment created successfully.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Comment  $comment
     * @return \Illuminate\Http\Response
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Comment  $comment
     * @return \Illuminate\Http\Response
     */
    public function edit(Comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Comment  $comment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'comment' => 'required'
        ]);
        $comment = Comment::find($id);
        if(Auth::user()->id == $comment->user_id){
            $comment->comment = $request->comment;
            $comment->save();
            Session::flash('success', 'Comment updated successfully.');
            return redirect()->back();
        }
        else{
            Session::flash('error', 'Access Denied!');
            return redirect()->back();

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Comment  $comment
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $comment = Comment::find($id);
        $post = Post::find($comment->post_id);
        if(Auth::user()->id == $comment->user_id || Auth::user()->id == $post->user_id || Auth::user()->utype == 'admin'){
            $comment->delete();
            Session::flash('success', 'Comment deleted successfully.');
            return redirect()->back();
            
        }
        else{
            Session::flash('error', 'Access Denied!');
            return redirect()->back();

        }
    }
}
