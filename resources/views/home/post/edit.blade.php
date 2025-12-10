<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">{{ \LaravelLocalization::transRoute('message.edit_post')}}</div>
            <div class="col-md-2">
                <a href="{{route('posts')}}" class="btn btn-secondary btn-block">{{ \LaravelLocalization::transRoute('message.posts')}}</a>
            </div>
        </div>
        <div class="card-body">
        <form action="{{\LaravelLocalization::localizeURL('post/update'.$post->id)}}" method="POST" >
               @csrf
                <div class="card card-block bg-white " style="padding= 10px;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <label for="title">{{ \LaravelLocalization::transRoute('message.post_title')}}: <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control form-control-success" value="{{$post->title}}">
                            </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-12">
                                <label for="content">{{ \LaravelLocalization::transRoute('message.post_content')}}: <span class="text-danger">*</span></label>
                                <textarea name="content" id="ckeditor" cols="30" rows="10" class="form-control form-control-success">
                                    {{$post->content}}
                                </textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <label for="school">{{ \LaravelLocalization::transRoute('message.school')}}: </label>
                                <select name="school" id="school" class="form-control form-control-primary" onchange="get_PostBaseClassName()">
                                    @if($post->school_id != null)
                                        <option value="{{$post->school_id}}">{{$post->school->name}}</option>
                                    @endif
                                        <option value="">{{ \LaravelLocalization::transRoute('message.select_school_name')}}</option>
                                   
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
                                <label for="baseClass">{{ \LaravelLocalization::transRoute('message.base_class_name')}}</label>
                                <select name="baseClass" id="baseClass" class="form-control form-control-primary" onchange="get_PostSubClassName()">
                                    @if($post->class_id != null)
                                        <option value="{{$post->class->base_class->id}}">{{ $post->class->base_class->name }}</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="subClass">{{ \LaravelLocalization::transRoute('message.class')}}</label>
                                <select name="subClass" id="subClass" class="form-control form-control-primary">
                                     @if($post->class_id != null)
                                        <option value="{{$post->class_id}}">{{ $post->class->name }}</option>
                                    @endif
                                    <option value="">{{ \LaravelLocalization::transRoute('message.select_class_name')}}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="padding-top: 10px;">
                        <div class="col-md-12">
                            <div class="col-md-8"></div>
                            <div class="col-md-2">
                                <a href="{{ route('posts') }}" class="btn btn-secondary btn-block"><i class="fa fa-cancel"></i> {{ \LaravelLocalization::transRoute('message.cancel')}}</a>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success btn-block"><i class="fa fa-save"></i> {{ \LaravelLocalization::transRoute('message.save')}}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @include('home.post.script')
</x-master-layout>