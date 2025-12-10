<x-master-layout>
    

<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$homework->title}} - Results</div>
        <div class="col-md-2">
            <a href="{{url('teacher/lessonHomeworks'.$homework->lesson_id)}}" class="btn btn-secondary btn-block">
                Back To Homeworks
            </a>
        </div>
    </div>
    <div class="card-body" style="padding: 15px;">
    <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Father Name</th>
                    <th>Class Name</th>
                    <th>Homework Text</th>
                    <th>File</th>
                    <th>Score</th>
                    <th>Submitted Date</th>
                    <th>Operations</th>
                   
               </tr> 
            </thead>
            <tbody>
                <?php $n = 1; ?>
                @foreach($homework_result as $result)
                    <tr>
                        <td>{{$n}}</td>
                        <td>{{$result->user->name}}</td>
                        <td>{{$result->user->father}}</td>
                        <td>{{$result->user->class->name}}</td>
                        <td>{{$result->homework_text}}</td>
                        <td>
                            @if($result->homework_file != null)
                                <a href="{{url('teacher/downloadStudentHomeworkFile'.$result->homework_file)}}" title="Add Score">
                                    
                                    <i class="fa fa-download"></i> {{$result->homework_file}}
                                </a>
                                
                            @else
                                Not Exist
                            @endif
                        </td>
                        <td>
                            @if($result->score != "")
                                {{$result->score}}
                            @else
                                <p class="text-warning">Still Not Assigned</p>
                                
                            @endif
                        </td>
                        <td>{{date('M j, Y h:ia', strtotime($result->created_at))}}</td>
                        <td>
                            <a href="" class="btn btn-success" data-toggle="modal" data-target="#addStudentHomeworkScore{{$result->id}}">
                                <i class="fa fa-plus"></i>
                            </a>
                        </td>
                        
                      @include('home.teacher.addHomeworkScore')
                    </tr>
                    
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</x-master-layout>