<x-master-layout>
    <div class="container">
        <!-- Filter Data -->
        <div class="box box-block bg-white responsive">
            <form action="{{route('options')}}" method="get">
                <!-- admin filter part -->
                @if(Auth::user()->utype == "admin")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <label for="filter_school">School Name: </label>
                                <select name="filter_school" id="filter_school" class="form-control form-control-primary" onchange="get_TestFilterBaseClass()">
                                    <option value="">Select School Name</option>
                                    @if(Auth::user()->school_id != null && Auth::user()->utype == 'admin')
                                        <option value="{{Auth::user()->school_id}}">{{ Auth::user()->school->name }}</option>
                                    @elseif(Auth::user()->school_id == null && Auth::user()->utype == 'admin')
                                        @foreach($schools as $school)
                                            <option value="{{$school->id}}">{{$school->name}}</option>
                                        @endforeach
                                    @endif
        
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="baseClass">Base Class Name: </label>
                                <select name="baseClass" id="baseClass" class="form-control form-control-primary" onchange="get_TestFilterSubject()">
        
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="filter_subject">Subject Name: </label>
                                <select name="filter_subject" id="filter_subject" onchange="get_TestFilterLessonName();" class="form-control form-control-primary" >
        
                                </select>
                            </div>
                            
        
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <label for="filter_lesson">Lesson: </label>
                                <select name="filter_lesson" id="filter_lesson" onchange="get_QuestionFilterTestName();" class="form-control form-control-primary" >
        
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="filter_test">Test: <span class="text-danger">*</span></label>
                                <select name="filter_test" id="filter_test" onchange="get_OptionFilterQuestionName();" class="form-control form-control-primary" >
        
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="filter_question">Question: <span class="text-danger">*</span></label>
                                <select name="filter_question" id="filter_question" class="form-control form-control-primary" >
        
                                </select>
                            </div>
                            
                        </div>
                    </div>
                   
                @endif
                <!-- teacher filter part -->
                @if(Auth::user()->utype == "teacher")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-3">
                                <label for="filter_subject">Subject Name: </label>
                                <select name="filter_subject" id="filter_subject"  onchange="get_TestFilterLessonName();" class="form-control form-control-primary" >
                                    <option value="">Select Subject From List</option>
                                    @foreach(Auth::user()->subjects as $subject)
                                        <option value="{{$subject->id}}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_lesson">Lesson: </label>
                                <select name="filter_lesson" id="filter_lesson" onchange="get_QuestionFilterTestName();" class="form-control form-control-primary" >
        
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_test">Test: <span class="text-danger">*</span></label>
                                <select name="filter_test" id="filter_test" onchange="get_OptionFilterQuestionName();" class="form-control form-control-primary" >
        
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_question">Question: <span class="text-danger">*</span></label>
                                <select name="filter_question" id="filter_question" class="form-control form-control-primary" >
        
                                </select>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="row" style="padding: 10px;">
                        <div class="col-md-12">
                            <div class="col-md-8"></div>
                            <div class="col-md-2">
                                <a href="{{ route('options') }}" class="btn btn-secondary btn-block"><i class="fa fa-trash"></i> Clear Filter</a>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
                            </div>
                        </div>
                </div>
            </form>
        </div>   
            <div>
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createOption">
                    <i class="fa fa-plus"></i> Create New Option
                </button>
        
            </div>
            
        <div class="card">
            <div class="card-header">Options</div>
            <div class="card-body" style="padding: 15px;">
            <table class="table responsive" id="table-1">
                    <thead>
                       <tr>
                            <th>ID</th>
                            <th>Option</th>
                            <th>Correct</th>
                            <th>Question</th>
                            <th>Test</th>
                            <th>Created Date</th>
                            <th>Operations</th>
                       </tr> 
                    </thead>
                    <tbody>
                        @foreach($options as $option)
                            <!-- Admin Part -->
                            <!-- Supper Admin -->
                            @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                <tr>
                                    <td>{{$option->id}}</td>
                                    <td>{{$option->question_option}}</td>
                                    <td>{{$option->correct == 1 ? 'Correct': 'Incorrect'}}</td>
                                    <td>{{$option->question->question}}</td>
                                    <td>{{$option->question->test->name}}</td>
                                    <td>{{date('M j, Y h:ia', strtotime($option->created_at))}}</td>
                                    <td>
                                        <a href="{{url('option/show'.$option->id)}}" class="btn btn-primary" ><i class="fa fa-eye"></i></a>
                                        <a href="{{url('option/edit'.$option->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                        <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteOption{{$option->id}}" ><i class="fa fa-trash"></i></button>
                                    </td>
                                    @include('home.options.delete')
                                </tr>
                            @endif
                            <!-- School Admin -->
                            @if(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                                @foreach(Auth::user()->school->classes as $class)
                                    @foreach($class->subjects as $subject)
                                        @foreach($subject->lessons as $lesson)
                                            @foreach($lesson->tests as $test)
                                                @foreach($test->questions as $question)
                                                    @foreach($question->options as $option1)
                                                        @if($option == $option1)
                                                            <tr>
                                                                <td>{{$option->id}}</td>
                                                                <td>{{$option->question_option}}</td>
                                                                <td>{{$option->correct == 1 ? 'Correct': 'Incorrect'}}</td>
                                                                <td>{{$option->question->question}}</td>
                                                                <td>{{$option->question->test->name}}</td>
                                                                <td>{{date('M j, Y h:ia', strtotime($option->created_at))}}</td>
                                                                <td>
                                                                    <a href="{{url('option/show'.$option->id)}}" class="btn btn-primary" ><i class="fa fa-eye"></i></a>
                                                                    <a href="{{url('option/edit'.$option->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                                    <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteOption{{$option->id}}" ><i class="fa fa-trash"></i></button>
                                                                </td>
                                                                @include('home.options.delete')
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                @endforeach
                            @endif
                            <!-- Teacher Part -->
                            @if(Auth::user()->utype == "teacher")
                                @foreach(Auth::user()->subjects as $subject)
                                    @foreach($subject->lessons as $lesson)
                                        @foreach($lesson->tests as $test)
                                            @foreach($test->questions as $question)
                                                @foreach($question->options as $option2)
                                                    @if($option == $option2)
                                                        <tr>
                                                            <td>{{$option->id}}</td>
                                                            <td>{{$option->question_option}}</td>
                                                            <td>{{$option->correct == 1 ? 'Correct': 'Incorrect'}}</td>
                                                            <td>{{$option->question->question}}</td>
                                                            <td>{{$option->question->test->name}}</td>
                                                            <td>{{date('M j, Y h:ia', strtotime($option->created_at))}}</td>
                                                            <td>
                                                                <a href="{{url('option/show'.$option->id)}}" class="btn btn-primary" ><i class="fa fa-eye"></i></a>
                                                                <a href="{{url('option/edit'.$option->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteOption{{$option->id}}" ><i class="fa fa-trash"></i></button>
                                                            </td>
                                                            @include('home.options.delete')
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                @endforeach
                            @endif
        
        
                            
                        @endforeach
                    </tbody>
                </table>
                
            </div>
        </div>
        @include('home.options.create')
        @include('home.test.script')

    </div>

</x-master-layout>