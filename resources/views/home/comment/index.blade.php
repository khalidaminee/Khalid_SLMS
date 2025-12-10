<x-master-layout>
<link rel="stylesheet" href="{{ mix('css/app.css') }}">

<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{\LaravelLocalization::transRoute('message.post') }} </div>
        <div class="col-md-2">
            <a href="{{route('posts')}}" class="btn btn-secondary btn-block">{{\LaravelLocalization::transRoute('message.posts') }}</a>
        </div>
    </div>
    <div class="card-body" style="padding: 15px;">
        
        <div class="row" style="padding: 10px;">
            <div class="col-md-12">
                <div class="box bg-white post post-3">
                    <div class="p-author">
                        <div class="avatar box-64">
                            <img class="b-a-radius-circle shadow-white" src="{{asset('ProfileImages/thumbnils/'.$post->user->profile_photo_path) }}" alt="">
                        </div>
                        <a class="text-black" href="#"><span class="underline" >{{$post->user->name}} {{$post->user->lastName}}</span></a>
                        <div>
                            <label class="btn btn-purple btn-sm"><i class="fa fa-user"></i> {{$post->user->utype}}</label> 
                            <label  class="btn btn-purple btn-sm">
                                @if($post->user->gender == "Male")
                                    <i class="fa fa-male"></i>
                                @else
                                    <i class="fa fa-female"></i>
                                @endif
                                    {{$post->user->gender}}
                            </label>
                        </div>
                    </div>
                    <div class="p-content">
                        <h5><a class="text-black" href="#">{{$post->title}}</a></h5>
                        <p class="mb-0-5">{!! $post->content !!}</p>
                        <p class="small text-uppercase text-muted mb-0">{{date('M j, Y h:ia', strtotime($post->created_at))}}</p>
                        @if($post->school_id != null)
                            <div class="box bg-white">
                                <div class="box-header" >{{\LaravelLocalization::transRoute('message.relatedTo') }}:</div>
                                <div style="padding: 5px;">
                                    <h6>{{\LaravelLocalization::transRoute('message.school') }}: {{$post->school->name}}</h6>
                                    @if($post->class_id != null)
                                        <h6>{{\LaravelLocalization::transRoute('message.class') }}: {{$post->class->name}}</h6>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                       
                    </div>

                   
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Comments -->
<div class="card">
    <div class="card-header">{{\LaravelLocalization::transRoute('message.comments') }}</div>
    <div class="card-body" style="padding: 10px;">
        <form action="{{\LaravelLocalization::localizeURL('comment/store'.$post->id)}}" method="POST">
            @csrf
            <div class="row" style="padding: 10px;">
                <div class="col-md-12">
                    <div class="col-md-10 has-success">
                        <textarea name="comment" id="comment" cols="30" rows="1" class="form-control form-control-success" placeholder="{{\LaravelLocalization::transRoute('message.write_your_comment_here') }}"></textarea>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success btn-block"><i class="fa fa-send"></i> {{\LaravelLocalization::transRoute('message.comment') }}</button>
                    </div>
                </div>
            </div>
        </form>
        <hr ><hr>
        @foreach($comments as $comment)
            <div class="row" style="padding: 5px;">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <div class="management mb-1 bg-white" style="padding:10px;">
                            <div class="m-item post post-3">
                                <div class="p-author">
                                    <div class="avatar box-64">
                                        <img class="b-a-radius-circle shadow-white" src="{{asset('ProfileImages/thumbnils/'.$comment->user->profile_photo_path) }}" alt="">
                                    </div>
                                    <a class="text-black" href="#"><span class="underline">{{$comment->user->name}} {{$comment->user->lastName}}</span></a>
                                    <div style="padding: 5px;">
                                        <label class="btn btn-purple btn-sm"><i class="fa fa-user"></i> {{$comment->user->utype}}</label> 
                                        <label  class="btn btn-purple btn-sm">
                                            @if($comment->user->gender == "Male")
                                                <i class="fa fa-male"></i>
                                            @else
                                                <i class="fa fa-female"></i>
                                            @endif
                                                {{$comment->user->gender}}
                                        </label>
                                    </div>
                                </div>
                                <div class="p-content">
                                
                                    <div class="text-black mb-0-5 mi-text">{!! $comment->comment !!}</div>
                                
                                    
                                    <div class="clearfix">
                                        <div class="float-md-left">
                                            @if($comment->user_id == Auth::user()->id)
                                                <a class="btn btn-primary btn-sm" href="" data-toggle="modal" data-target="#editComment{{$comment->id}}"><i class="ti-pencil mr-0-5"></i>{{\LaravelLocalization::transRoute('message.edit') }}</a>
                                            @endif
                                            @if(Auth::user()->id == $comment->user_id || Auth::user()->id == $post->user_id || Auth::user()->utype == 'admin')
                                                <a class="btn btn-danger btn-sm" href="#" data-toggle="modal" data-target="#deleteComment{{$comment->id}}"><i class="ti-trash mr-0-5"></i>{{\LaravelLocalization::transRoute('message.delete') }}</a>
                                                @include('home.comment.delete')
                                            @endif
                                        </div>
                                        <div class="float-md-right">
                                            <span class="font-90 text-muted">{{date('M j, Y h:ia', strtotime($comment->created_at))}}</span>
                                        </div>
                                    </div>

                                </div>
                               
                                
                            </div>
                        </div>
                    </div>
                </div>
                @include('home.comment.edit')
            </div>
   
        @endforeach
        <nav style="padding: 10px;">
            <div class="pagination-md">
                <div class="page-item">
                     {!! $comments->links() !!}
                </div>
            </div>
        </nav>
        
    </div>
</div>
</x-master-layout>