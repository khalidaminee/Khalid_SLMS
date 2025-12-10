<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">
                <a href="{{url('student/fileDownload'.$file->name)}}">
                    <i class="fa fa-download"></i>
                    {{$file->name}}
                </a>
            </div>
            <div class="col-md-2">
                <a href="{{url('student/lessonDetails'.$file->lesson_id)}}" class="btn btn-secondary btn-block">
                    Back To Files
                </a>
            </div>
            
        </div>
        <div class="card-body" style="padding: 10px;">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    @if($file->extension == 'avi' || $file->extension == 'mp4'|| 
                            $file->extension == 'm4v' || $file->extension =="mpg" || $file->extension == "mpeg" 
                            || $file->extension == "wmv"  || $file->extension == "mov" || $file->extension == "rm" || $file->extension == "ram"
                            || $file->extension == "swf" || $file->extension == "flv" || $file->extension == "ogg" || $file->extension == "webm")
                            <video  controls autoplay>
                            <source src="{{asset('LessonFiles/'.$file->name)}}" type="video/mp4">
                            <source src="movie.ogg" type="video/ogg">
                            Your browser does not support the video tag.
                        </video>
                    @elseif($file->extension == 'mp3' || $file->extension == 'mid' || $file->extension == 'midi' 
                            || $file->extension == 'wma' || $file->extension == 'aac' || $file->extension == 'wav' )
                        <audio controls>
                            <source src="horse.ogg" type="audio/ogg">
                            <source src="{{asset('LessonFiles/'.$file->name)}}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    @else
                        <iframe src="{{asset('LessonFiles/'.$file->name) }}" width="430" height="300" frameborder="0"></iframe>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</x-master-layout>