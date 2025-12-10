<x-master-layout>
    

<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$lesson->title}} - Tests</div>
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
                    <th>#</th>
                    <th>Test Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>End Date</th>
                    <th>Created Date</th>
                    <th>Operations</th>
               </tr> 
            </thead>
            <tbody>
                <?php $n = 1; ?>
                @foreach($tests as $test)
                    <tr>
                        <td>{{$n}}</td>
                        <td>{{$test->name}}</td>
                        <td>{{$test->description}}</td>
                        <td>{{$test->duration}} minutes</td>
                        @if(date('Y/m/d', strtotime($test->end_date)) >= date('Y/m/d', strtotime(now())))
                            <td class="text-primary">{{date('M j, Y', strtotime($test->end_date))}}</td>
                         @else
                            <td class="text-danger">{{date('M j, Y', strtotime($test->end_date))}}</td>
                        @endif
                        
                        <td>{{date('M j, Y h:ia', strtotime($test->created_at))}}</td>
                        
                        <td>
                            <a href="{{url('teacher/testResults'.$test->id)}}" class="btn btn-purple"><i class="fa fa-users"></i></a>
                        </td>
                      
                    </tr>
                    
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</x-master-layout>