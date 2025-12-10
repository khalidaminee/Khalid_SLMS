<x-master-layout>
@if(app()->getLocale() == 'en')
	<style type="text/css">
		div#testTimer{
			z-index: 900;
			position: fixed;
			top: 60px;
			right: 20px;
		}
		
	</style>
@endif
@if(app()->getLocale() == 'ps' || app()->getLocale() == 'fa')
	<style type="text/css">
		div#testTimer{
			z-index: 900;
			position: fixed;
			top: 60px;
			left: 20px;
		}
	</style>
@endif
   

    <div class="alert alert-warning" style="display: none;" id="timer-alert">{{ \LaravelLocalization::transRoute('message.time_is_over_test_form_submitted') }}</div>
    <div class="card" style="padding: 15px;">
        <div class="card-heaer"><h6>{{ \LaravelLocalization::transRoute('message.about_test')}}</h6></div>
        <div class="card-body">
            <table class="table responsive">
                <thead>
                    <tr>
                        <th>{{ \LaravelLocalization::transRoute('message.name')}}</th>
                        <th>{{ \LaravelLocalization::transRoute('message.description')}}</th>
                        <th>{{ \LaravelLocalization::transRoute('message.duration')}}</th>
                        <th>{{ \LaravelLocalization::transRoute('message.end_date')}}</th>
                        <th>{{ \LaravelLocalization::transRoute('message.created_date')}}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$test->name}}</td>
                        <td>{{$test->description}}</td>
                        <td>{{$test->duration}} {{ \LaravelLocalization::transRoute('message.minutes')}}</td>
                       
                        @if(date('Y/m/d', strtotime($test->end_date)) >= date('Y/m/d', strtotime(now())))
                            <td class="text-primary">{{date('M j, Y', strtotime($test->end_date))}}</td>
                         @else
                            <td class="text-danger">{{date('M j, Y', strtotime($test->end_date))}}</td>
                        @endif
                        

                        <td>{{date('M j, Y h:ia', strtotime($test->created_at))}}</td>
                    </tr>
                </tbody>
            </table>
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-8"></div>
                    <div class="col-md-2">
                        <div id="check-result">
                            @if($test_result > 0)
                                <a href="{{url('student/showResult/'.$test->id.'/'.$testResult->id)}}" class="btn btn-success btn-block"><i class="fa fa-eye"></i> {{ \LaravelLocalization::transRoute('message.view_result')}}</a>
                                
                            @endif
                        </div>
                    
                    </div>
                    <div class="col-md-2">
                        <a href="{{url('student/lessonTests'.$test->lesson_id)}}" class="btn btn-black btn-block"><i class="fa fa-close"></i> {{ \LaravelLocalization::transRoute('message.cancel')}}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@if($test_result == 0)
    <div class="card" id="testFormCard">
        <div class="card-header">
            <div class="col-md-4"><h6>{{ \LaravelLocalization::transRoute('message.questions')}}</h6></div>
            <!-- Test Timer -->
            <div class="col-md-4" id="testTimer">
                <h2 id="count_down" style="color: blue; {{ $test->duration == 0 || $test->duration == '' ? 'display:none;':'' }}">
                    {{$test->duration}}
                </h2>
             </div>
            <div class="col-md-4"></div>
        </div>
        
        <form action="{{\LaravelLocalization::localizeURL('student/storeTest'.$test->id)}}" method="POST"  id="storeTestForm">
                @csrf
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
                                        {{$i}}. <input type="radio" name="questions[{{$question->id}}]" value="{{$option->id}}"> {{$option->question_option}}
                                    </div>
                                    <?php $i++; ?>
                                @endforeach
                            </div>
                        </div>
                        <?php $n++; ?>
                    @endforeach
                </div>
                <div class="card-footer">
                    <div class="col-md-12">
                        <div class="col-md-10"></div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success btn-block"><i class="fa fa-send"></i> {{ \LaravelLocalization::transRoute('message.submit')}}</button>
                        </div>
                    </div>
                </div>
            </form>
     
        
    </div>
@endif
@include('home.student.script')
</x-master-layout>