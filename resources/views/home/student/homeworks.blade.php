<x-master-layout>
    

<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$lesson->title}} - {{ \LaravelLocalization::transRoute('message.homeworks') }}</div>
        <div class="col-md-2">
            <a href="{{url('student/lessons'.$lesson->subject_id)}}" class="btn btn-secondary btn-block">
            {{ \LaravelLocalization::transRoute('message.lessons') }}
            </a>
        </div>
    </div>
    <div class="card-body" style="padding: 15px;">
        <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>{{ \LaravelLocalization::transRoute('message.id') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.title') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.description') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.files') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.end_date') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.lesson') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.created_by') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.created_date') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.operations') }}</th>
               </tr> 
            </thead>
            <tbody>
                @foreach($homeworks as $homework)
                    <tr>
                        <td>{{$homework->id}}</td>
                        <td>{{$homework->title}}</td>
                        <td>{{$homework->description}}</td>
                        <td>
                            <a href="{{url('student/downloadHomeworkFile'.$homework->file)}}">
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
                            @if(count($homework->homework_result->where('user_id', '=', Auth::user()->id)) == 0)
                                @if(date('Y/m/d', strtotime($homework->end_date)) >= date('Y/m/d', strtotime(now())))
                                    <a href="{{url('student/submitHomework'.$homework->id)}}" class="btn btn-purple  text-uppercase label-left mb-0-25">
                                        <span class="btn-label"><i class="fa fa-send"></i></span>
                                        {{ \LaravelLocalization::transRoute('message.submit') }}
                                    </a>
                                @else
                                    <button class="btn btn-danger btn-block ">{{ \LaravelLocalization::transRoute('message.expired') }}</button>
                                @endif 
                            @else

                                @foreach($homework->homework_result->where('user_id', '=', Auth::user()->id) as $result)
                                    @if($result->homework_id == $homework->id)
                                        <a href="{{url('student/showHomeworkResult/'.$homework->id.'/'.$result->id)}}" class="btn btn-success btn-block">{{ \LaravelLocalization::transRoute('message.submitted_viewResult') }}</a>

                                   
                                    @endif
                                @endforeach
                            
                            @endif
                               
                            
                            
                               
                          

                            
                        </td>
                        
                    </tr>
                    
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</x-master-layout>