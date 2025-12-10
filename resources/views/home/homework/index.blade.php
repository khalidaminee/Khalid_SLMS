<x-master-layout>
<!-- Filter Data -->
<div class="box box-block bg-white">
	<form action="{{route('homeworks')}}" method="get">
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
                        <a href="{{ route('homeworks') }}" class="btn btn-secondary btn-block"><i class="fa fa-trash"></i> Clear Filter</a>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
                    </div>
                </div>
        </div>
    </form>
</div>    
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createHomework">
            <i class="fa fa-plus"></i> Create New Homework
        </button>

    </div>
    
<div class="card">
    <div class="card-header">Homeworks</div>
    <div class="card-body" style="padding: 15px;">
        <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>File</th>
                    <th>End Date</th>
                    <th>Lesson</th>
                    <th>Created By</th>
                    <th>Created Date</th>
                    <th>Operations</th>
               </tr> 
            </thead>
            <tbody>
                @foreach($homeworks as $homework)
                <!-- Addmin part -->
                    <!-- Supper Admin -->
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                        <tr>
                            <td>{{$homework->id}}</td>
                            <td>{{$homework->title}}</td>
                            <td>{{$homework->description}}</td>
                            <td>
                                <a href="{{url('homework/downloadFile'.$homework->file)}}">
                                    <div>
                                        @if($homework->extension == 'pdf')
                                            <img src="{{asset('icons/pdf_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                        @elseif($homework->extension == 'docx' || $homework->extension == 'doc')
                                            <img src="{{asset('icons/word_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                        @elseif($homework->extension == 'xls' || $homework->extension == 'xlsx' )
                                            <img src="{{asset('icons/excel_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                        @elseif($homework->extension == 'avi' || $homework->extension == 'mp4' )
                                            <img src="{{asset('icons/vidow_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                        @elseif($homework->extension == 'mp3' || $homework->extension == 'mp4' )
                                            <img src="{{asset('icons/mp3_40px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                        @else
                                            <img src="{{asset('icons/file_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                        @endif
                                    </div><br>
                                    {{$homework->file}}
                                </a>
                            </td>
                            <td>{{ date('M j, Y', strtotime($homework->end_date))}}</td>
                            <td >
                                <a href="{{url('lesson/show'.$homework->lesson_id)}}" class="btn btn-secondary btn-md"  style="border-radius: 5px;">
                                    {{$homework->lesson->title}}
                                </a>
                            </td>
                            <td>
                                
                                    {{$homework->user->name}} ({{ $homework->user->utype }})
                            
                            </td>
                            <td>{{date('M j, Y h:ia', strtotime($homework->created_at))}}</td>
                            <td>
                                <a href="{{url('homework/edit'.$homework->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteHomework{{$homework->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            @include('home.homework.delete')
                        </tr>
                    @endif
                    <!-- School Admin -->
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                        @foreach(Auth::user()->school->classes as $class)
                            @foreach($class->subjects as $subject)
                                @foreach($subject->lessons as $lesson)
                                    @foreach($lesson->homework as $homework1)
                                        @if($homework == $homework1)
                                            <tr>
                                                <td>{{$homework->id}}</td>
                                                <td>{{$homework->title}}</td>
                                                <td>{{$homework->description}}</td>
                                                <td>
                                                    <a href="{{url('homework/downloadFile'.$homework->file)}}">
                                                        <div>
                                                            @if($homework->extension == 'pdf')
                                                                <img src="{{asset('icons/pdf_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                            @elseif($homework->extension == 'docx' || $homework->extension == 'doc')
                                                                <img src="{{asset('icons/word_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                            @elseif($homework->extension == 'xls' || $homework->extension == 'xlsx' )
                                                                <img src="{{asset('icons/excel_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                            @elseif($homework->extension == 'avi' || $homework->extension == 'mp4' )
                                                                <img src="{{asset('icons/vidow_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                            @elseif($homework->extension == 'mp3' || $homework->extension == 'mp4' )
                                                                <img src="{{asset('icons/mp3_40px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                            @else
                                                                <img src="{{asset('icons/file_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                            @endif
                                                        </div><br>
                                                        {{$homework->file}}
                                                    </a>
                                                </td>
                                                <td>{{ date('M j, Y', strtotime($homework->end_date))}}</td>
                                                <td >
                                                    <a href="{{url('lesson/show'.$homework->lesson_id)}}" class="btn btn-secondary">
                                                        {{$homework->lesson->title}}
                                                    </a>
                                                </td>
                                                <td>
                                                    
                                                        {{$homework->user->name}} ({{ $homework->user->utype }})
                                                
                                                </td>
                                                <td>{{date('M j, Y h:ia', strtotime($homework->created_at))}}</td>
                                                <td>
                                                    <a href="{{url('homework/edit'.$homework->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                    <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteHomework{{$homework->id}}" ><i class="fa fa-trash"></i></button>
                                                </td>
                                                @include('home.homework.delete')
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
                                
                            @foreach($lesson->homework as $homework2)
                                    @if($homework == $homework2)
                                    <tr>
                                            <td>{{$homework->id}}</td>
                                            <td>{{$homework->title}}</td>
                                            <td>{{$homework->description}}</td>
                                            <td>
                                                <a href="{{url('homework/downloadFile'.$homework->file)}}">
                                                    <div>
                                                        @if($homework->extension == 'pdf')
                                                            <img src="{{asset('icons/pdf_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                        @elseif($homework->extension == 'docx' || $homework->extension == 'doc')
                                                            <img src="{{asset('icons/word_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                        @elseif($homework->extension == 'xls' || $homework->extension == 'xlsx' )
                                                            <img src="{{asset('icons/excel_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                        @elseif($homework->extension == 'avi' || $homework->extension == 'mp4' )
                                                            <img src="{{asset('icons/vidow_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                        @elseif($homework->extension == 'mp3' || $homework->extension == 'mp4' )
                                                            <img src="{{asset('icons/mp3_40px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                        @else
                                                            <img src="{{asset('icons/file_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
                                                        @endif
                                                    </div><br>
                                                    {{$homework->file}}
                                                </a>
                                            </td>
                                            <td>{{ date('M j, Y', strtotime($homework->end_date))}}</td>
                                            <td >
                                                <a href="{{url('lesson/show'.$homework->lesson_id)}}" class="btn btn-secondary">
                                                    {{$homework->lesson->title}}
                                                </a>
                                            </td>
                                            <td>
                                                
                                                    {{$homework->user->name}} ({{ $homework->user->utype }})
                                            
                                            </td>
                                            <td>{{date('M j, Y h:ia', strtotime($homework->created_at))}}</td>
                                            <td>
                                                <a href="{{url('homework/edit'.$homework->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteHomework{{$homework->id}}" ><i class="fa fa-trash"></i></button>
                                            </td>
                                            @include('home.homework.delete')
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach
                        @endforeach
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('home.homework.create')
@include('home.test.script')

</x-master-layout>