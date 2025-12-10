<x-master-layout>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-12">
                <!-- Filter Data -->
                <div class="box box-block bg-white">
                    <form action="{{route('lessons')}}" method="get">
                        <!-- admin filter part -->
                        @if(Auth::user()->utype == "admin")
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-3">
                                        <label for="filter_school">School Name: </label>
                                        <select name="filter_school" id="filter_school" class="form-control form-control-primary" onchange="get_lessonFilterBaseClass()">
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
                                        <select name="baseClass" id="baseClass" class="form-control form-control-primary" onchange="get_LessonFilterSubject()">
                
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="filter_subject">Subject Name: </label>
                                        <select name="filter_subject" id="filter_subject" class="form-control form-control-primary" >
                
                                        </select>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="row" style="padding: 10px;">
                                <div class="col-md-12">
                                    <div class="col-md-8"></div>
                                    <div class="col-md-2">
                                        <a href="{{ route('lessons') }}" class="btn btn-secondary btn-block"><i class="fa fa-trash"></i> Clear Filter</a>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!-- Teacher Filter part -->
                        @if(Auth::user()->utype == "teacher")
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-6">
                                        <label for="filter_subject">Subject Name: </label>
                                        <select name="filter_subject" id="filter_subject" class="form-control form-control-primary" >
                                            <option value="">Select Subject From List</option>
                                            @foreach(Auth::user()->subjects as $subject)
                                                <option value="{{$subject->id}}">{{ $subject->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="row" style="padding: 10px;">
                                <div class="col-md-12">
                                    <div class="col-md-8"></div>
                                    <div class="col-md-2">
                                        <a href="{{ route('lessons') }}" class="btn btn-secondary btn-block"><i class="fa fa-trash"></i> Clear Filter</a>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
                
                    <div>
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createLesson">
                            <i class="fa fa-plus"></i> Create New Lesson
                        </button>
                
                    </div>
                    
                <div class="card">
                    <div class="card-header">Lessons</div>
                    <div class="card-body" style="padding: 15px;">
                    <table class="table responsive" id="table-1">
                            <thead>
                               <tr>
                                    <th>ID</th>
                                    <th>Lesson title</th>
                                    <th>Page</th>
                                    <th>Start Date</th>
                                    <th>Subject</th>
                                    <th>Base Class</th>
                                    <th>Create By</th>
                                    <th>Created Date</th>
                                    <th>Operations</th>
                               </tr> 
                            </thead>
                            <tbody>
                                @foreach($lessons as $lesson)
                                    <!-- Admin Part -->
                                    
                                    <!-- Supper Admin Part -->
                                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                        <tr>
                                            <td>{{$lesson->id}}</td>
                                            <td>
                                                {{ substr($lesson->title, 0, 100)}} {{strlen($lesson->title) > 100 ? '...':''}}
                                            </td>
                                            <td>{{$lesson->page}}</td>
                                            <td>{{date('M j, Y', strtotime($lesson->start_date))}}</td>
                                            <td>{{$lesson->subject->name}}</td>
                                            <td>{{$lesson->subject->base_class->name}}</td>
                                            <td>{{ $lesson->users->name }}</td>
                                            <td>{{date('M j, Y h:ia', strtotime($lesson->created_at))}}</td>
                                            <td>
                                                <a href="{{url('lesson/files'.$lesson->id)}}" class="btn btn-purple" ><i class="fa fa-plus"></i></a>
                                                <a href="{{url('lesson/show'.$lesson->id)}}" class="btn btn-primary" ><i class="fa fa-eye"></i></a>
                                                <a href="{{url('lesson/edit'.$lesson->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteLesson{{$lesson->id}}" ><i class="fa fa-trash"></i></button>
                                            </td>
                                            @include('home.lesson.delete')
                                        </tr>
                                        
                                    @endif
                                        <!-- School Admin Part -->
                                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                                    
                                        @foreach(Auth::user()->school->classes as $class)
                                        
                                            @foreach($class->subjects as $subject)
                                                @foreach($subject->lessons as $lesson1)
                                                    @if($lesson == $lesson1)
                                                        <tr>
                                                            <td>{{$lesson->id}}</td>
                                                            <td>
                                                                {{ substr($lesson->title, 0, 100)}} {{strlen($lesson->title) > 100 ? '...':''}}
                                                            </td>
                                                            <td>{{$lesson->page}}</td>
                                                            <td>{{date('M j, Y', strtotime($lesson->start_date))}}</td>
                                                            <td>{{$lesson->subject->name}}</td>
                                                            <td>{{$lesson->subject->base_class->name}}</td>
                                                            <td>{{ $lesson->users->name }}</td>
                                                            <td>{{date('M j, Y h:ia', strtotime($lesson->created_at))}}</td>
                                                            <td>
                                                                <a href="{{url('lesson/files'.$lesson->id)}}" class="btn btn-purple" ><i class="fa fa-plus"></i></a>
                                                                <a href="{{url('lesson/show'.$lesson->id)}}" class="btn btn-primary" ><i class="fa fa-eye"></i></a>
                                                                <a href="{{url('lesson/edit'.$lesson->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteLesson{{$lesson->id}}" ><i class="fa fa-trash"></i></button>
                                                            </td>
                                                            @include('home.lesson.delete')
                                                        </tr>
                
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        @endforeach
                                    @endif
                                
                                        
                                    <!-- Teacher Part -->
                                    @if(Auth::user()->utype == "teacher")
                                        @foreach(Auth::user()->subjects as $subject)
                                            @foreach($subject->lessons as $lesson2)
                                                @if($lesson == $lesson2)
                                                    <tr>
                                                        <td>{{$lesson->id}}</td>
                                                        <td>
                                                            {{ substr($lesson->title, 0, 100)}} {{strlen($lesson->title) > 100 ? '...':''}}
                                                        </td>
                                                        <td>{{$lesson->page}}</td>
                                                        <td>{{date('M j, Y', strtotime($lesson->start_date))}}</td>
                                                        <td>{{$lesson->subject->name}}</td>
                                                        <td>{{$lesson->subject->base_class->name}}</td>
                                                        <td>{{ $lesson->users->name }}</td>
                                                        <td>{{date('M j, Y h:ia', strtotime($lesson->created_at))}}</td>
                                                        <td>
                                                            <a href="{{url('lesson/files'.$lesson->id)}}" class="btn btn-purple" ><i class="fa fa-plus"></i></a>
                                                            <a href="{{url('lesson/show'.$lesson->id)}}" class="btn btn-primary" ><i class="fa fa-eye"></i></a>
                                                            <a href="{{url('lesson/edit'.$lesson->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                        </td>
                                                    </tr>
                
                                                @endif
                
                                            @endforeach
                                        @endforeach
                                    @endif
                
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @include('home.lesson.create')
                @include('home.lesson.script')
                @include('home.subject.script')

            </div>
        </div>
    </div>

</x-master-layout>