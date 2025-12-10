<x-master-layout>
   
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">{{$file->name}}</div>
            <div class="col-md-2">
                <a href="{{url('post/files'.$post->id)}}" class="btn btn-secondary btn-block">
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
                              
                            <div class="video-container">
                                <video  controls autoplay loop muted>
                                    <source src="{{asset('PostFiles/'.$file->name)}}" type="video/mp4">
                                    <source src="{{asset('PostFiles/'.substr($file->name, 0, strlen($file->name) - strlen($file->extension) ).'ogg')}}" type="video/ogg">
                                    Your browser does not support the video tag.
                                </video>

                            </div>
                    @elseif($file->extension == 'mp3' || $file->extension == 'mid' || $file->extension == 'midi' 
                            || $file->extension == 'wma' || $file->extension == 'aac' || $file->extension == 'wav' )
                        <audio controls>
                            <source src="{{asset('PostFiles/'.substr($file->name, 0, strlen($file->name) - strlen($file->extension) ).'ogg')}}" type="audio/ogg">
                            <source src="{{asset('PostFiles/'.$file->name)}}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    @else
                        <iframe src="{{asset('PostFiles/'.$file->name) }}" width="430" height="300" frameborder="0">
                        </iframe>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</x-master-layout>