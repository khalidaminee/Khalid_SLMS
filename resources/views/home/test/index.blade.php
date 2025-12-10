<x-master-layout>
<!-- Filter Data -->
<div class="box box-block bg-white">
	<form action="{{route('tests')}}" method="get">
        <!-- admin filter part -->
		@if(Auth::user()->utype == "admin")
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-3">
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
                    <div class="col-md-3">
                        <label for="baseClass">Base Class Name: </label>
                        <select name="baseClass" id="baseClass" class="form-control form-control-primary" onchange="get_TestFilterSubject()">

                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_subject">Subject Name: </label>
                        <select name="filter_subject" id="filter_subject" onchange="get_TestFilterLessonName();" class="form-control form-control-primary" >

                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_lesson">Lesson: <span class="text-danger">*</span></label>
                        <select name="filter_lesson" id="filter_lesson" class="form-control form-control-primary" >

                        </select>
                    </div>

                </div>
            </div>
           
        @endif
        <!-- teacher filter part -->
        @if(Auth::user()->utype == "teacher")
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <label for="filter_subject">Subject Name: </label>
                        <select name="filter_subject" id="filter_subject"  onchange="get_TestFilterLessonName();" class="form-control form-control-primary" >
                            <option value="">Select Subject From List</option>
                            @foreach(Auth::user()->subjects as $subject)
                                <option value="{{$subject->id}}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="filter_lesson">Lesson: <span class="text-danger">*</span></label>
                        <select name="filter_lesson" id="filter_lesson" class="form-control form-control-primary" >

                        </select>
                    </div>
                   
                </div>
            </div>
        @endif
        <div class="row" style="padding: 10px;">
                <div class="col-md-12">
                    <div class="col-md-8"></div>
                    <div class="col-md-2">
                        <a href="{{ route('tests') }}" class="btn btn-secondary btn-block"><i class="fa fa-trash"></i> Clear Filter</a>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
                    </div>
                </div>
        </div>
    </form>
</div>   
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createTest">
            <i class="fa fa-plus"></i> Create New Test
        </button>

    </div>
    
<div class="card">
    <div class="card-header">Tests</div>
    <div class="card-body" style="padding: 15px;">
    <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>ID</th>
                    <th>Test Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>End Date</th>
                    <th>Lesson Title</th>
                    <th>Subject Name</th>
                    <th>Created Date</th>
                    <th>Operations</th>
               </tr> 
            </thead>
            <tbody>
                @forelse($tests as $test)
                    <!-- Supper Admin Part -->
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                
                        <tr>
                            <td>{{$test->id}}</td>
                            <td>{{$test->name}}</td>
                            <td>
                                {{ substr($test->description, 0, 100)}} {{strlen($test->description) > 100 ? '...':''}}
                            </td>
                            <td>{{$test->duration}}</td>
                            <td>{{date('M j, Y', strtotime($test->end_date))}}</td>
                            <td>
                                @if($test->lesson_id != null)
                                    {{$test->lesson->title}}
                                @endif
                            </td>
                            <td>
                                @if($test->lesson_id != null)
                                    {{$test->lesson->subject->name}}
                                @endif
                            </td>
                            <td>{{date('M j, Y h:ia', strtotime($test->created_at))}}</td>
                            <td>
                                <a href="{{url('test/questions'.$test->id)}}" class="btn btn-success" ><i class="fa fa-question"></i></a>
                                <a href="{{url('test/show'.$test->id)}}" class="btn btn-purple" ><i class="fa fa-eye"></i></a>
                                <a href="{{url('test/edit'.$test->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteTest{{$test->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            @include('home.test.delete')
                        </tr>
                    @endif
                    <!-- School Admin -->
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                        @foreach(Auth::user()->school->classes as $class)
                            @foreach($class->subjects as $subject)
                                @foreach($subject->lessons as $lesson)
                                    @foreach($lesson->tests as $test1)
                                        @if($test1 == $test)
                                            <tr>
                                                <td>{{$test->id}}</td>
                                                <td>{{$test->name}}</td>
                                                <td>
                                                    {{ substr($test->description, 0, 100)}} {{strlen($test->description) > 100 ? '...':''}}
                                                </td>
                                                <td>{{$test->duration}}</td>
                                                <td>{{date('M j, Y', strtotime($test->end_date))}}</td>
                                                <td>
                                                    @if($test->lesson_id != null)
                                                        {{$test->lesson->title}}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($test->lesson_id != null)
                                                        {{$test->lesson->subject->name}}
                                                    @endif
                                                </td>
                                                <td>{{date('M j, Y h:ia', strtotime($test->created_at))}}</td>
                                                <td>
                                                    <a href="{{url('test/questions'.$test->id)}}" class="btn btn-success" ><i class="fa fa-question"></i></a>    
                                                    <a href="{{url('test/show'.$test->id)}}" class="btn btn-purple" ><i class="fa fa-eye"></i></a>
                                                    <a href="{{url('test/edit'.$test->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                    <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteTest{{$test->id}}" ><i class="fa fa-trash"></i></button>
                                                </td>
                                                @include('home.test.delete')
                                            </tr>
                                        @endif
                                    @endforeach   
                                @endforeach
                            @endforeach
                        @endforeach
                    @endif 
                    <!-- Teacher Part -->
                    @if(Auth::user()->utype == "teacher")
                        @foreach(Auth::user()->subjects as $subject)
                            @foreach($subject->lessons as $lesson)
                                @foreach($lesson->tests as $test1)
                                    @if($test == $test1)
                                        <tr>
                                            <td>{{$test->id}}</td>
                                            <td>{{$test->name}}</td>
                                            <td>
                                                {{ substr($test->description, 0, 100)}} {{strlen($test->description) > 100 ? '...':''}}
                                            </td>
                                            <td>{{$test->duration}}</td>
                                            <td>{{date('M j, Y', strtotime($test->end_date))}}</td>
                                            <td>
                                                @if($test->lesson_id != null)
                                                    {{$test->lesson->title}}
                                                @endif
                                            </td>
                                            <td>
                                                @if($test->lesson_id != null)
                                                    {{$test->lesson->subject->name}}
                                                @endif
                                            </td>
                                            <td>{{date('M j, Y h:ia', strtotime($test->created_at))}}</td>
                                            <td>
                                                <a href="{{url('test/questions'.$test->id)}}" class="btn btn-success" ><i class="fa fa-question"></i></a>
                                                <a href="{{url('test/show'.$test->id)}}" class="btn btn-primary" ><i class="fa fa-eye"></i></a>
                                                <a href="{{url('test/edit'.$test->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteTest{{$test->id}}" ><i class="fa fa-trash"></i></button>
                                            </td>
                                            @include('home.test.delete')
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach
                        @endforeach
                    @endif
                @empty
                    <div class="alert alert-danger">
                        Do not find any record for this query.
                    </div>
                @endforelse
               
            </tbody>
        </table>
    </div>
</div>
@include('home.test.create')
@include('home.test.script')

</x-master-layout>