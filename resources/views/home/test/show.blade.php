<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">View Test</div>
            <div class="col-md-2">
                <a href="{{url('tests')}}" class="btn btn-outline-primary btn-block">Tests</a>
            </div>
        </div>
        <div class="card-body" style="padding: 15px;">
            <h5>Test Name: {{$test->name}}</h5>
            <h6>End Date: {{date('M j, Y', strtotime($test->end_date))}}</h6>
            <h6>Duration: {{$test->duration}} Minutes</h6>
            <div class="box" style="padding: 15px;">
                <div class="box-header">
                    - Related -
                </div>
                <div class="box-body">
                    <h6>School Name: {{$test->lesson->subject->base_class->school->name}}</h6>
                    <h6>Class Name: {{$test->lesson->subject->base_class->name}}</h6>
                    <h6>Subject: {{$test->lesson->subject->name}}</h6>
                    <h6>Lesson: {{$test->lesson->title}}</h6>
                </div>
            </div>
            <div class="box" style="padding: 15px;">
                <div class="box-header">
                    - Description -
                </div>
                <div class="box-body">
                    <h6>{{$test->description}}</h6>
                    
                </div>
            </div>
        </div>
    </div>
</x-master-layout>