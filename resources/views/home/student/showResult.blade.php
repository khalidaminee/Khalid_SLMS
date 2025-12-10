<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="div col-md-10"> Your  Result</div>
            <div class="col-md-2">
                <a href="{{url('student/lessonTests'.$test->lesson_id)}}" class="btn btn-outline-black btn-block">Back To Tests</a>
            </div>
           
        </div>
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
            <hr>
            <div class="card">
                <div class="card-header">Test Details</div>
                <div class="card-body" style="padding: 15px;">
                    <?php $n = 1; ?>
                    @foreach($questions as $question)
                        <div class="box" style="padding:10px;">
                            <div>{{$n}}. {{$question->question}}</div>
                            <div>
                                <a href="{{asset('QuestionImages/'.$question->image)}}">
                                    <img src="{{asset('QuestionImages/thumbnils/'.$question->image)}}" alt="">
                                </a>
                            </div>
                            <div class="card-body" style="padding: 10px;">
                                <?php $i = 1 ?>
                                @foreach($question->options as $option)
                                    <div class="box" style="padding: 5px;">
                                       <div class="row">
                                           <div class="col-md-12">
                                               <div class="col-md-10">
                                                    {{$i}}. {{$option->question_option}}
                                               </div>
                                               <div class="col-md-2">
                                                    @if($option->correct == 1)
                                                        <label class="btn btn-success">Correct</label>
                                                    @endif
                                               </div>
                                           </div>
                                       </div>
                                    </div>
                                    <?php $i++; ?>
                                @endforeach
                            </div>
                            
                            <div class="card">
                                <div class="card-header">Your Answer</div>
                                <div class="card-body" style="padding: 10px;">
                                    @foreach($question->test_result_option as $resultOption)
                                        @if($resultOption->question_id == $question->id && $resultOption->user_id == auth()->user()->id)
                                            <div class="box" style="padding: 10px;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="col-md-10">
                                                            <input type="radio" checked> {{$resultOption->option_text}}
                                                        </div>
                                                        <div class="col-md-2">
                                                            @if($resultOption->correct == 1)
                                                                <label class="btn btn-success">Correct</label>
                                                            @else
                                                                <label class="btn btn-danger">Incorrect</label>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            Score: 
                                            @if($resultOption->correct == 1)
                                                {{$question->score}}
                                            @else
                                                0
                                            @endif
                                        @endif
                                    @endforeach
                                   
                                </div>
                            </div>
                        </div>
                        <?php $n++; ?>
                    @endforeach
                </div>
            </div>
        </div>
        
       
    </div>
</x-master-layout>