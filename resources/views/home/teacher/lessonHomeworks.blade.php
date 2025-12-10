<x-master-layout>
    

<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$lesson->title}} - Homeworks</div>
        <div class="col-md-2">
            <a href="{{url('teacher/lessons'.$lesson->subject_id)}}" class="btn btn-secondary btn-block">
                Back To Lessons
            </a>
        </div>
    </div>
    <div class="card-body" style="padding: 15px;">
        <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>File</th>
                    <th>End Date</th>
                    <th>Lesson</th>
                    <th>Created By</th>
                    <th>Created Date</th>
                    <th>Operations</th>
               </tr> 
            </thead>
            <tbody>
                @foreach($homeworks as $homework)
                    <tr>
                        <td>{{$homework->id}}</td>
                        <td>{{$homework->title}}</td>
                        <td>{{$homework->description}}</td>
                        <td>
                            <a href="{{url('teacher/downloadHomeworkFile'.$homework->file)}}">
                                <div>
                                    @if($homework->extension == 'pdf')
                                        <img src="{{asset('icons/pdf_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                    @elseif($homework->extension == 'docx' || $homework->extension == 'doc')
                                        <img src="{{asset('icons/word_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                    @elseif($homework->extension == 'xls' || $homework->extension == 'xlsx' )
                                        <img src="{{asset('icons/excel_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                    @elseif($homework->extension == 'avi' || $homework->extension == 'mp4' )
                                        <img src="{{asset('icons/vidow_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                    @elseif($homework->extension == 'mp3' || $homework->extension == 'mp4' )
                                        <img src="{{asset('icons/mp3_40px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                    @else
                                        <img src="{{asset('icons/file_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                    @endif
                                </div><br>
                                  <i class="fa fa-download"></i> {{$homework->file}}
                            </a>
                        </td>
                        @if(date('Y/m/d', strtotime($homework->end_date)) >= date('Y/m/d', strtotime(now())))
                            <td class="text-primary">{{ date('M j, Y', strtotime($homework->end_date))}}</td>
                        @else
                            <td class="text-danger">{{ date('M j, Y', strtotime($homework->end_date))}}</td>
                        @endif
                        <td >{{$homework->lesson->title}} </td>
                        <td>{{$homework->user->name}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($homework->created_at))}}</td>
                        <td>
                            <a href="{{url('teacher/homeworkResults'.$homework->id)}}" class="btn btn-purple">
                                <i class="fa fa-users"></i>
                            </a>
                        </td>
                        
                    </tr>
                    
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</x-master-layout>