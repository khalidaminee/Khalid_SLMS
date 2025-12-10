<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">Lesson Files Form</div>
            <div class="col-md-2">
            </div>
        </div>
        <form action="{{\LaravelLocalization::localizeURL('lesson/addFiles'.$lesson->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="padding: 15px;">
                
                <div class="row">
                    <div class="col-md-12" >
                        <div class="col-md-6">
                            <label for="file">Files: </label>
                            <input type="file" name="files[]" id="files" class="form-control" multiple required>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mt-2">Less:</h6>
                            <h5>{{$lesson->title}}</h5>
                        </div>

                    </div>
                </div>
                
              
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('lessons')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success btn-block label-left" onclick="NProgress.start();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                        <!-- onclick="preventDefault();" -->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header">Lesson Files</div>
        <div class="card-body" style="padding: 15px;">
            <table class="table responsive" id="table-1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lesson title</th>
                        <th>File Name</th>
                        <th>File</th>
                        <th>Created Date</th>
                        <th>Operations</th>
                    </tr> 
                </thead>
                <tbody>
                    @foreach($files as $file)
                        <tr>
                            <td>{{$file->id}}</td>
                            <td>{{$file->lesson->title}}</td>
                            <td>{{$file->name}}</td>
                            <td>
                                @if($file->extension == 'jpg' || $file->extension == 'jpeg' || $file->extension == 'png' || $file->extension == 'gif' ||$file->extension == 'svg' )
                                    <a href="{{asset('LessonFiles/'.$file->name)}}">
                                        <img src="{{asset('LessonFiles/thumbnils/'.$file->name)}}" alt="{{$file->name}}" width="100px;">
                                    </a>
                                
                                @elseif($file->extension == 'pdf')
                                    <img src="{{asset('icons/pdf_64px.png')}}" alt="{{$file->name}}"  width="100px;">
                                @elseif($file->extension == 'docx' || $file->extension == 'doc')
                                    <a href="{{url('lesson/viewLessonFile/'.$file->id) }}">
                                        <img src="{{asset('icons/word_48px.png')}}" alt="{{$file->name}}"  width="100px;">
                                    </a>
                                @elseif($file->extension == 'xls' || $file->extension == 'xlsx' )
                                    <img src="{{asset('icons/excel_48px.png')}}" alt="{{$file->name}}"  width="100px;">
                                @elseif($file->extension == 'avi' || $file->extension == 'mp4'|| 
                                    $file->extension == 'm4v' || $file->extension =="mpg" || $ifle->extension == "mpeg" 
                                    || $file->extension == "wmv"  || $file->extension == "mov" || $file->extension == "rm" || $file->extension == "ram"
                                    || $file->extension == "swf" || $file->extension == "flv" || $file->extension == "ogg" || $file->extension == "webm")
                                    <a href="{{url('lesson/viewLessonFile/'.$file->id) }}">
                                        <img src="{{asset('icons/video_64px.png')}}" alt="{{$file->name}}"  width="100px;">
                                    </a>
                                @elseif($file->extension == 'mp3' || $file->extension == 'mid' || $file->extension == 'midi' 
                                    || $file->extension == 'wma' || $file->extension == 'aac' || $file->extension == 'wav' )
                                    <a href="{{url('lesson/viewLessonFile/'.$file->id) }}">
                                        <img src="{{asset('icons/mp3_40px.png')}}" alt="{{$file->name}}"  width="100px;">
                                    </a>
                                @else
                                    <img src="{{asset('icons/file_48px.png')}}" alt="{{$file->name}}"  width="100px;">
                                @endif
                                
                            </td>
                            <td>{{date('M j, Y h:ia', strtotime($file->created_at))}}</td>
                            <td>
                                <a href="{{url('lesson/fileDownload'.$file->name)}}" class="btn btn-purple" ><i class="fa fa-download"></i></a>
                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteLessonFile{{$file->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            @include('home.lesson.deleteFile')
                        </tr>
                        
                        
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-master-layout>