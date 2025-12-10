<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">
                Submitted Homework Result
            </div>
            <div class="col-md-2">
                <a href="{{url('student/lessonHomeworks'.$homework->lesson_id)}}" class="btn btn-secondary btn-block">Back To Homeworks</a>
            </div>
        </div>
        <div class="card-body" style="padding: 20px;">
            <table class="table responsive">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Submiited Text</th>
                        <th>Sumitted File</th>
                        <th>Score</th>
                        <th>Submitted Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$homework_result->id}}</td>
                        <td>{{$homework_result->homework_text}}</td>
                        <td>
                            @if($homework_result->homework_file != null)
                                {{$homework_result->homework_file}}
                            @else
                                Not Exist
                            @endif
                        </td>
                        <td>
                            @if($homework_result->score != "")
                                {{$homework_result->score}}
                            @else
                                <p class="text-warning">Still Not Assigned</p>
                            @endif
                        </td>
                        <td>{{date('M j, Y h:ia', strtotime($homework_result->created_at))}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-master-layout>