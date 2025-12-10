<x-master-layout>
    <div class="card">
        <div class="card-header">Your Test Quick Result</div>
        <div class="card-body" style="padding: 15px;">
            <table class="table responsive">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Lesson</th>
                        <th>Test</th>
                        <th>Your Score</th>
                        <th>Submited Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$test->lesson->subject->name}}</td>
                        <td>{{$test->lesson->title}}</td>
                        <td>{{$test->name}}</td>
                        <td>{{$test_result->result}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($test_result->created_at))}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="col-md-8"></div>
            <div class="col-md-2">
                <a href="{{url('student/lessonTests'.$test->lesson_id)}}" class="btn btn-black btn-block"><i class="fa fa-close"></i> Cancel</a>
            </div>
            <div class="col-md-2">
                <a href="{{url('student/showResult/'.$test->id.'/'.$test_result->id)}}" class="btn btn-success btn-block"><i class="fa fa-eye"></i> View Details</a>
            </div>
        </div>
    </div>
</x-master-layout>