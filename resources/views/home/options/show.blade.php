<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">View Option</div>
            <div class="col-md-2">
                <a href="{{url('options')}}" class="btn btn-outline-primary btn-block">Options</a>
            </div>
        </div>
        <div class="card-body" style="padding: 15px;">
            <h6>Option: {{$option->question_option}}</h6>
           
         
            <div class="box" style="padding: 15px;">
                <div class="box-header">
                    - Related -
                </div>
                <div class="box-body">
                    <h6>Question: {{$option->question->question}}</h6>
                    <h6>Test: {{$option->question->test->name}}</h6>
                    <h6>Lesson: {{$option->question->test->lesson->title}}</h6>
                    <h6>Subject: {{$option->question->test->lesson->subject->name}}</h6>
                    <h6>Class Name: {{$option->question->test->lesson->subject->base_class->name}}</h6>
                    <h6>School Name: {{$option->question->test->lesson->subject->base_class->school->name}}</h6>
                </div>
            </div>
           
        </div>
    </div>
</x-master-layout>