<x-master-layout>
<link rel="stylesheet" href="{{ mix('css/app.css') }}">

<div class="row">
    <div class="col-md-12 mb-2 mb-md-0">
        
        <button class="btn btn-primary btn-float" type="button" data-toggle="collapse" data-target="#createPost" aria-expanded="false" aria-controls="createPost">
            <i class="fa fa-plus"></i> {{\LaravelLocalization::transRoute('message.create_post') }} <span class="s-caret"><i class="fa fa-angle-down"></i></span>
        </button>
        <button class="btn btn-primary btn-float" type="button" data-toggle="collapse" data-target="#filterPosts" aria-expanded="false" aria-controls="filterPosts">
            <i class="fa fa-list"></i> {{\LaravelLocalization::transRoute('message.filter_posts') }} <span class="s-caret"><i class="fa fa-angle-down"></i></span>
        </button>
        <!-- Create Post -->
        <div class="collapse" id="createPost">
            <form action="{{\LaravelLocalization::localizeURL('post/store')}}" method="POST" enctype="multipart/form-data">
               @csrf
                <div class="card card-block bg-white " style="padding= 10px;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <label for="title">{{\LaravelLocalization::transRoute('message.post_title') }}: </label>
                                <input type="text" name="title" id="title" class="form-control form-control-success">
                            </div>
                            <div class="col-md-6">
                                <label for="files">{{\LaravelLocalization::transRoute('message.post_files') }}: </label>
                                <input type="file" name="files[]" id="files" class="form-control form-control-primary " multiple>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-12">
                                <label for="content">{{\LaravelLocalization::transRoute('message.post_content') }}: </label>
                                <textarea name="content" id="ckeditor" cols="30" rows="10" class="form-control form-control-success"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <label for="school">{{\LaravelLocalization::transRoute('message.school') }}: </label>
                                <select name="school" id="school" class="form-control form-control-primary" onchange="get_PostBaseClassName()">
                                    <option value="">{{\LaravelLocalization::transRoute('message.select_school_name') }}</option>
                                    @if(Auth::user()->school_id != null)
                                        <option value="{{Auth::user()->school_id}}">{{Auth::user()->school->name}}</option>
                                    @else
                                        @foreach($schools as $school)
                                            <option value="{{$school->id}}">{{$school->name}}</option>
                                        @endforeach
                                    @endif

                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="baseClass">{{\LaravelLocalization::transRoute('message.base_class_name') }}</label>
                                <select name="baseClass" id="baseClass" class="form-control form-control-primary" onchange="get_PostSubClassName()">

                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="subClass">{{\LaravelLocalization::transRoute('message.class') }}</label>
                                <select name="subClass" id="subClass" class="form-control form-control-primary">

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="padding-top: 10px;">
                        <div class="col-md-12">
                            <div class="col-md-10"></div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success btn-block" onclick="NProgress.start();"><i class="fa fa-save"></i> {{\LaravelLocalization::transRoute('message.save') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Filter Data -->
        <div class="collapse" id="filterPosts">
            
            <div class="box box-block bg-white">
                <form action="{{route('posts')}}" method="get">
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4 has-control">
                                <label for="filter_school">{{\LaravelLocalization::transRoute('message.school') }}: </label>
                                <select name="filter_school" id="filter_school" class="form-control form-control-primary" onchange="get_FilterPostBaseClassName()">
                                    <option value="">{{\LaravelLocalization::transRoute('message.select_school_name') }}</option>
                                    @if(Auth::user()->school_id != null && Auth::user()->utype == 'admin')
                                        <option value="{{Auth::user()->school->id}}">{{ Auth::user()->school->name }}</option>
                                    @elseif(Auth::user()->school_id == null && Auth::user()->utype == 'admin')
                                        @foreach($schools as $school)
                                            <option value="{{$school->id}}">{{$school->name}}</option>
                                        @endforeach
                                    @endif

                                </select>
                            </div>
                            <div class="col-md-4 has-control">
                                <label for="filter_baseClass">{{\LaravelLocalization::transRoute('message.base_class_name') }}: </label>
                                <select name="filter_baseClass" id="filter_baseClass" onchange="get_FilterPostSubClassName()" class="form-control form-control-primary" >

                                </select>
                            </div>
                           <div class="col-md-4">
                                <label for="filter_subClass">{{\LaravelLocalization::transRoute('message.class') }}: </label>
                                <select name="filter_subClass" id="filter_subClass" class="form-control form-control-primary">

                                </select>
                           </div>
                        </div>
                    </div>
                    <div class="row" style="padding: 10px;">
                        <div class="col-md-12">
                            <div class="col-md-8"></div>
                            <div class="col-md-2">
                                <a href="{{ route('posts') }}" class="btn btn-secondary btn-block"><i class="fa fa-trash"></i> {{\LaravelLocalization::transRoute('message.clear_filter') }}</a>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> {{\LaravelLocalization::transRoute('message.filter') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</div>

<div class="card">
    <div class="card-header font-semibold text-xl text-black-800">{{ \LaravelLocalization::transRoute('message.posts')}}</div>
    <div class="card-body" style="padding: 15px;">
        @forelse($posts as $post)
            @if($post->school_id != null && Auth::user()->school_id == $post->school_id)
                @if($post->class_id != null && Auth::user()->class_id == $post->class_id || Auth::user()->id == $post->user_id)
                    <div class="row" style="padding: 15px;">
                    <div class="col-md-12">
                        <div class="box bg-white post post-3">
                            
                            <div class="p-author">
                                <div class="avatar box-64">
                                    <a href="{{asset('ProfileImages/'.$post->user->profile_photo_path) }}" class="image-popup-no-margins">
                                        <img class="b-a-radius-circle shadow-white img-fluid rounded-full object-cover " 
                                        src="{{asset('ProfileImages/thumbnils/'.$post->user->profile_photo_path) }}" alt="">
                                    </a>
                                </div>
                                <a class="text-black font-semibold text-x2 text-gray-500" href="#"><span class="underline">{{$post->user->name}} {{$post->user->lastName}}</span></a>
                                <div style="padding: 5px;">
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
                                <h2 class="font-semibold text-xl text-black-800">{{$post->title}}</h2>
                                <table>
                                    
                                    <tr>
                                        <td>{!! $post->content !!}</td>
                                    </tr>
                                </table>
                                <p class="small text-uppercase text-muted mb-0">{{date('M j, Y h:ia', strtotime($post->created_at))}}</p>
                                @if($post->school_id != null)
                                    <div class="box bg-white">
                                        <div class="box-header" >{{ \LaravelLocalization::transRoute('message.relatedTo')}}:</div>
                                        <div style="padding: 5px;">
                                            <h6>{{ \LaravelLocalization::transRoute('message.school')}}: {{$post->school->name}}</h6>
                                            @if($post->class_id != null)
                                                <h6>{{ \LaravelLocalization::transRoute('message.class')}}: {{$post->class->name}}</h6>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                
                                @if(count($post->files) != 0)
                                    <a href="{{url('post/files'.$post->id)}}" class="btn btn-success label-right">
                                    <i class="fa fa-eye"></i> {{ \LaravelLocalization::transRoute('message.files')}} ({{count($post->files)}})<span class="btn-label"><i class="ti-angle-right"></i></span>
                                    </a>
                                @else
                                    @if(Auth::user()->id == $post->user_id)
                                        <a href="{{url('post/files'.$post->id)}}" class="btn btn-success label-right">
                                            <i class="fa fa-plus"></i> {{ \LaravelLocalization::transRoute('message.files')}} <span class="btn-label"><i class="ti-angle-right"></i></span>
                                        </a>
                                    @endif
                                @endif
                            </div>

                            <div class="p-info clearfix">
                                <div class="float-xs-left">
                                    <a class="text-success" href="{{ url('post/comments'.$post->id) }}"><i class="fa fa-comment"></i>{{ \LaravelLocalization::transRoute('message.comments')}}</a>
                                </div>
                                <div class="float-xs-right">
                                    @if($post->user_id == Auth::user()->id)
                                        <a class="text-priamry" href="{{ url('post/edit'.$post->id)}}"><i class="fa fa-edit"></i>{{ \LaravelLocalization::transRoute('message.edit')}}</a>&nbsp&nbsp
                                    @endif
                                    @if($post->user_id == Auth::user()->id || Auth::user()->utype == 'admin')
                                        <a class="text-danger" href="#" data-toggle="modal" data-target="#deletePost{{$post->id}}"><i class="fa fa-trash"></i>{{ \LaravelLocalization::transRoute('message.delete')}}</a>
                                        @include('home.post.delete')
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                @else
                    <div class="row" style="padding: 15px;">
                    <div class="col-md-12">
                        <div class="box bg-white post post-3">
                            
                            <div class="p-author">
                                <div class="avatar box-64">
                                    <a href="{{asset('ProfileImages/'.$post->user->profile_photo_path) }}" class="image-popup-no-margins">
                                        <img class="b-a-radius-circle shadow-white img-fluid rounded-full object-cover " 
                                        src="{{asset('ProfileImages/thumbnils/'.$post->user->profile_photo_path) }}" alt="">
                                    </a>
                                </div>
                                <a class="text-black font-semibold text-x2 text-gray-500" href="#"><span class="underline">{{$post->user->name}} {{$post->user->lastName}}</span></a>
                                <div style="padding: 5px;">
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
                                <h2 class="font-semibold text-xl text-black-800">{{$post->title}}</h2>
                                <table>
                                    
                                    <tr>
                                        <td>{!! $post->content !!}</td>
                                    </tr>
                                </table>
                                <p class="small text-uppercase text-muted mb-0">{{date('M j, Y h:ia', strtotime($post->created_at))}}</p>
                                @if($post->school_id != null)
                                    <div class="box bg-white">
                                        <div class="box-header" >{{ \LaravelLocalization::transRoute('message.relatedTo')}}:</div>
                                        <div style="padding: 5px;">
                                            <h6>{{ \LaravelLocalization::transRoute('message.school')}}: {{$post->school->name}}</h6>
                                            
                                        </div>
                                    </div>
                                @endif
                                
                                @if(count($post->files) != 0)
                                    <a href="{{url('post/files'.$post->id)}}" class="btn btn-success label-right">
                                    <i class="fa fa-eye"></i> {{ \LaravelLocalization::transRoute('message.files')}} ({{count($post->files)}})<span class="btn-label"><i class="ti-angle-right"></i></span>
                                    </a>
                                @else
                                    @if(Auth::user()->id == $post->user_id)
                                        <a href="{{url('post/files'.$post->id)}}" class="btn btn-success label-right">
                                            <i class="fa fa-plus"></i> {{ \LaravelLocalization::transRoute('message.files')}} <span class="btn-label"><i class="ti-angle-right"></i></span>
                                        </a>
                                    @endif
                                @endif
                            </div>

                            <div class="p-info clearfix">
                                <div class="float-xs-left">
                                    <a class="text-success" href="{{ url('post/comments'.$post->id) }}"><i class="fa fa-comment"></i>{{ \LaravelLocalization::transRoute('message.comments')}}</a>
                                </div>
                                <div class="float-xs-right">
                                    @if($post->user_id == Auth::user()->id)
                                        <a class="text-priamry" href="{{ url('post/edit'.$post->id)}}"><i class="fa fa-edit"></i>{{ \LaravelLocalization::transRoute('message.edit')}}</a>&nbsp&nbsp
                                    @endif
                                    @if($post->user_id == Auth::user()->id || Auth::user()->utype == 'admin')
                                        <a class="text-danger" href="#" data-toggle="modal" data-target="#deletePost{{$post->id}}"><i class="fa fa-trash"></i>{{ \LaravelLocalization::transRoute('message.delete')}}</a>
                                        @include('home.post.delete')
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                @endif
            @else
                <div class="row" style="padding: 15px;">
                    <div class="col-md-12">
                        <div class="box bg-white post post-3">
                            
                            <div class="p-author">
                                <div class="avatar box-64">
                                    <a href="{{asset('ProfileImages/'.$post->user->profile_photo_path) }}" class="image-popup-no-margins">
                                        <img class="b-a-radius-circle shadow-white img-fluid rounded-full object-cover " 
                                        src="{{asset('ProfileImages/thumbnils/'.$post->user->profile_photo_path) }}" alt="">
                                    </a>
                                </div>
                                <a class="text-black font-semibold text-x2 text-gray-500" href="#"><span class="underline">{{$post->user->name}} {{$post->user->lastName}}</span></a>
                                <div style="padding: 5px;">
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
                                <h2 class="font-semibold text-xl text-black-800">{{$post->title}}</h2>
                                <table>
                                    
                                    <tr>
                                        <td>{!! $post->content !!}</td>
                                    </tr>
                                </table>
                                <p class="small text-uppercase text-muted mb-0">{{date('M j, Y h:ia', strtotime($post->created_at))}}</p>
                           
                                
                                @if(count($post->files) != 0)
                                    <a href="{{url('post/files'.$post->id)}}" class="btn btn-success label-right">
                                    <i class="fa fa-eye"></i> {{ \LaravelLocalization::transRoute('message.files')}} ({{count($post->files)}})<span class="btn-label"><i class="ti-angle-right"></i></span>
                                    </a>
                                @else
                                    @if(Auth::user()->id == $post->user_id)
                                        <a href="{{url('post/files'.$post->id)}}" class="btn btn-success label-right">
                                            <i class="fa fa-plus"></i> {{ \LaravelLocalization::transRoute('message.files')}} <span class="btn-label"><i class="ti-angle-right"></i></span>
                                        </a>
                                    @endif
                                @endif
                            </div>

                            <div class="p-info clearfix">
                                <div class="float-xs-left">
                                    <a class="text-success" href="{{ url('post/comments'.$post->id) }}"><i class="fa fa-comment"></i>{{ \LaravelLocalization::transRoute('message.comments')}}</a>
                                </div>
                                <div class="float-xs-right">
                                    @if($post->user_id == Auth::user()->id)
                                        <a class="text-priamry" href="{{ url('post/edit'.$post->id)}}"><i class="fa fa-edit"></i>{{ \LaravelLocalization::transRoute('message.edit')}}</a>&nbsp&nbsp
                                    @endif
                                    @if($post->user_id == Auth::user()->id || Auth::user()->utype == 'admin')
                                        <a class="text-danger" href="#" data-toggle="modal" data-target="#deletePost{{$post->id}}"><i class="fa fa-trash"></i>{{ \LaravelLocalization::transRoute('message.delete')}}</a>
                                        @include('home.post.delete')
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>

            @endif
           
        @empty
            <div class="alert alert-danger">No matching records found for this query.</div>
        @endforelse
        <div class="row">
            <div class="col-md-12">
                <div class="pagination paginate responsive">
                    {{$posts->links()}}
                </div>
            </div>
        </div>
    </div>
    
</div>

@include('home.post.script')
</x-master-layout>