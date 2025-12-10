<x-master-layout>
    

<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$test->name}} - Results</div>
        <div class="col-md-2">
            <a href="{{url('teacher/lessonTests'.$test->lesson_id)}}" class="btn btn-secondary btn-block">
                Back To Tests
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
                    <th>Score</th>
                    <th>Submitted Date</th>
                    <th>Operations</th>
                   
               </tr> 
            </thead>
            <tbody>
                <?php $n = 1; ?>
                @foreach($testResults as $result)
                    <tr>
                        <td>{{$n}}</td>
                        <td>{{$result->user->name}}</td>
                        <td>{{$result->user->father}}</td>
                        <td>{{$result->user->class->name}}</td>
                        <td>{{$result->result}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($result->created_at))}}</td>
                        <td>
                            <a href="{{url('teacher/showTestResult/'.$test->id.'/'.$result->id.'/'.$result->user_id)}}" class="btn btn-success">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                        
                      
                    </tr>
                    
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</x-master-layout>