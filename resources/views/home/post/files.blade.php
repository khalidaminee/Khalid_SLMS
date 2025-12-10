<x-master-layout>
    @if(Auth::user()->id == $post->user_id)
        <div>
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addFileToPost">
                <i class="fa fa-plus"></i> {{\LaravelLocalization::transRoute('message.add_new_file') }}
            </button>

        </div>
    @endif
    <div class="card responsive">
        <div class="card-header">
            <div class="col-md-10">{{\LaravelLocalization::transRoute('message.post_files') }}</div>
            <div class="col-md-2">
                <a href="{{route('posts')}}" class="btn btn-secondary btn-block">{{\LaravelLocalization::transRoute('message.posts') }}</a>
            </div>
            
        </div>
        <div class="card-body" style="padding: 15px;">
            <div>
                <h6>{{\LaravelLocalization::transRoute('message.post_title') }}: {{$post->title}}</h6>
            </div>
            <table class="table responsive" id="table-1">
                <thead>
                    <tr>
                        <th>{{\LaravelLocalization::transRoute('message.id') }}</th>
                        <th>{{\LaravelLocalization::transRoute('message.file_name') }}</th>
                        <th>{{\LaravelLocalization::transRoute('message.file') }}</th>
                        <th>{{\LaravelLocalization::transRoute('message.uploaded_by') }}</th>
                        <th>{{\LaravelLocalization::transRoute('message.upload_date') }}</th>
                        <th>{{\LaravelLocalization::transRoute('message.operations') }}</th>
                    </tr> 
                </thead>
                <tbody>
                    @foreach($files as $file)
                        <tr>
                            <td>{{$file->id}}</td>
                            <td>{{$file->name}}</td>
                            <td>
                                @if($file->extension == 'jpg' || $file->extension == 'jpeg' || $file->extension == 'png' || $file->extension == 'gif' ||$file->extension == 'svg' )
                                    <a href="{{asset('PostFiles/'.$file->name)}}">
                                        <img src="{{asset('PostFiles/thumbnils/'.$file->name)}}" alt="{{$file->name}}" width="100px;">
                                    </a>
                                
                                @elseif($file->extension == 'pdf')
                                    <img src="{{asset('icons/pdf_64px.png')}}" alt="{{$file->name}}"  width="100px;">
                                @elseif($file->extension == 'docx' || $file->extension == 'doc')
                                <a href="{{url('post/viewPostFile'.$post->id.'/'.$file->id) }}">
                                    <img src="{{asset('icons/word_48px.png')}}" alt="{{$file->name}}"  width="100px;">
                                </a>
                                @elseif($file->extension == 'xls' || $file->extension == 'xlsx' )
                                <img src="{{asset('icons/excel_48px.png')}}" alt="{{$file->name}}"  width="100px;">
                                @elseif($file->extension == 'avi' || $file->extension == 'mp4'|| 
                                    $file->extension == 'm4v' || $file->extension =="mpg" || $ifle->extension == "mpeg" 
                                    || $file->extension == "wmv"  || $file->extension == "mov" || $file->extension == "rm" || $file->extension == "ram"
                                    || $file->extension == "swf" || $file->extension == "flv" || $file->extension == "ogg" || $file->extension == "webm")
                                    <a href="{{url('post/viewPostFile'.$post->id.'/'.$file->id) }}">
                                        <img src="{{asset('icons/video_64px.png')}}" alt="{{$file->name}}"  width="100px;">
                                    </a>
                                @elseif($file->extension == 'mp3' || $file->extension == 'mid' || $file->extension == 'midi' 
                                    || $file->extension == 'wma' || $file->extension == 'aac' || $file->extension == 'wav' )
                                <img src="{{asset('icons/mp3_40px.png')}}" alt="{{$file->name}}"  width="100px;">
                                @else
                                <img src="{{asset('icons/file_48px.png')}}" alt="{{$file->name}}"  width="100px;">
                                @endif
                            </td>
                            <td>{{$file->user->name}}</td>
                            <td>{{date('M j, Y h:ia', strtotime($file->created_at))}}</td>
                            <td>
                                <a href="{{url('post/fileDownload'.$file->name)}}" class="btn btn-purple" ><i class="fa fa-download"></i></a>
                                @if(Auth::user()->id == $post->user_id || Auth::user()->utype == 'admin')
                                    <buutton class="btn btn-danger"  data-toggle="modal" data-target="#deletePostFile{{$file->id}}" >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    
                                @endif
                            </td>
                           
                            @include('home.post.deleteFile')
                        </tr>
                        
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('home.post.addFiles')
</x-master-layout>