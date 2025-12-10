<x-master-layout>
    

<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$lesson->title}} - {{ \LaravelLocalization::transRoute('message.tests') }}</div>
        <div class="col-md-2">
            <a href="{{url('student/lessons'.$lesson->subject_id)}}" class="btn btn-secondary btn-block">
            {{ \LaravelLocalization::transRoute('message.back_to') }} {{ \LaravelLocalization::transRoute('message.lessons') }}
            </a>
        </div>
    </div>
    <div class="card-body" style="padding: 15px;">
    <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>#</th>
                    <th>{{ \LaravelLocalization::transRoute('message.name') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.description') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.duration') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.end_date') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.created_date') }}</th>
                    <th>{{ \LaravelLocalization::transRoute('message.operations') }}</th>
               </tr> 
            </thead>
            <tbody>
                <?php $n = 1; ?>
                @foreach($tests as $test)
                    <tr>
                        <td>{{$n}}</td>
                        <td>{{$test->name}}</td>
                        <td>{{$test->description}}</td>
                        <td>{{$test->duration}} {{ \LaravelLocalization::transRoute('message.minutes') }}</td>
                        @if(date('Y/m/d', strtotime($test->end_date)) >= date('Y/m/d', strtotime(now())))
                            <td class="text-primary">{{date('M j, Y', strtotime($test->end_date))}}</td>
                         @else
                            <td class="text-danger">{{date('M j, Y', strtotime($test->end_date))}}</td>
                        @endif
                        
                        <td>{{date('M j, Y h:ia', strtotime($test->created_at))}}</td>
                        
                        <td>
                            
                            @if(count($test_results->where('test_id', '=', $test->id)) == 0)
                                @if(date('Y/m/d', strtotime($test->end_date)) >= date('Y/m/d', strtotime(now())))
                                    @if(count($test->questions))
                                        <?php $option = 0; ?>
                                        @foreach($test->questions as $q)
                                            <?php $option = count($q->options); ?>
                                        @endforeach
                                            @if($option > 0)
                                                
                                                <a href="{{url('test/start'.$test->id)}}" class="btn btn-purple text-uppercase label-left mb-0-25" >
                                                    <span class="btn-label"><i class="fa fa-refresh"></i></span>
                                                    {{ \LaravelLocalization::transRoute('message.start') }}
                                                </a>

                                            @else

                                                <button class="btn btn-info"><i class="fa fa-spin fa-spinner"></i> {{ \LaravelLocalization::transRoute('message.adding_options') }} </button>
                                            @endif
                                    @else
                                        <button class="btn btn-info"><i class="fa fa-spin fa-spinner"></i>  {{ \LaravelLocalization::transRoute('message.adding_questions') }}</button>
                                    @endif

                                @else
                                    <button class="btn btn-danger btn-block ">{{ \LaravelLocalization::transRoute('message.expired') }}</button>
                                @endif 
                            @else

                                @foreach($test_results as $result)
                                    @if($result->test_id == $test->id)
                                        <a href="{{url('student/showResult/'.$test->id.'/'.$result->id)}}" class="btn btn-success btn-block">{{ \LaravelLocalization::transRoute('message.submitted_viewResult') }}</a>

                                    @endif
                                @endforeach
                            
                            @endif
                            
                        </td>
                      
                    </tr>
                    
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</x-master-layout>