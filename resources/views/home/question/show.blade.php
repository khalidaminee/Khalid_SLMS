<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">View Question</div>
            <div class="col-md-2">
                <a href="{{url('questions')}}" class="btn btn-outline-primary btn-block">Questions</a>
            </div>
        </div>
        <div class="card-body" style="padding: 15px;">
            <h6>Question: {{$question->question}}</h6>
            <h6>Score: {{$question->score}}</h6>
            @if($question->image != null)
                <h6>Image:</h6>
                <div> 
                    <a href="{{asset('QuestionImages/'.$question->image)}}" ><img src="{{asset('QuestionImages/thumbnils/'.$question->image)}}" alt="{{$question->image}}"></a>
                </div>
            @endif
            <div class="box" style="padding: 15px;">
                <div class="box-header">
                    - Related -
                </div>
                <div class="box-body">
                    <h6>School Name: {{$question->test->lesson->subject->base_class->school->name}}</h6>
                    <h6>Class Name: {{$question->test->lesson->subject->base_class->name}}</h6>
                    <h6>Subject: {{$question->test->lesson->subject->name}}</h6>
                    <h6>Lesson: {{$question->test->lesson->title}}</h6>
                    <h6>Test: {{$question->test->name}}</h6>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">Question's Options</div>
                        <div class="card-body" style="padding: 5px;">
                            @foreach($question->options as $option)
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-1">
                                          ID:  {{$option->id}}
                                        </div>
                                        <div class="col-md-9">
                                            {{ $option->question_option}}
                                        </div>
                                        <div class="col-md-2">
                                            @if($option->correct == 0)
                                                <label  class="btn btn-danger">Incorrect</label>
                                            @elseif($option->correct == 1)
                                                <label for="" class="btn btn-success">Correct</label>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
</x-master-layout>