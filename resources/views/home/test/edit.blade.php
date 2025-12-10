<x-master-layout>
    <div class="card">
        <div class="card-header">Edit Test Form</div>
        <form action="{{\LaravelLocalization::localizeURL('test/update'.$test->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="padding: 15px;">
                @if(Auth::user()->utype == "admin")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                            <label for="school">School Name: <span class="text-danger">*</span></label>
                                <select name="school" id="school" class="form-control" onchange="get_TestBaseClass()">
                                    @if($test->lesson_id != null)
                                        <option value="{{$test->lesson->subject->base_class->school->id}}">{{$test->lesson->subject->base_class->school->name}}</option>
                                    @endif
                                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                        @foreach($schools as $school)
                                            <option value="{{$school->id}}">{{$school->name}}</option>
                                        @endforeach
                                    @else
                                        <option value="{{Auth::user()->school_id}}">{{Auth::user()->school->name }}</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="base_class">Base Class Name: <span class="text-danger">*</span></label>
                                <select name="base_class" id="base_class" class="form-control" onchange="get_TestSubject()">
                                    @if($test->lesson_id != null)
                                        <option value="{{$test->lesson->subject->base_class->id}}">{{$test->lesson->subject->base_class->name}}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <label for="subject">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control" onchange="get_TestLesson()">
                                    @if($test->lesson_id != null)
                                        <option value="{{$test->lesson->subject->id}}">{{$test->lesson->subject->name}}</option>
                                    @endif
                                </select>
                            </div>
                @endif
                <!-- teacher part -->
                @if(Auth::user()->utype == "teacher")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <label for="subject">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control" onchange="get_TestLesson()">
                                    @if($test->lesson_id != null)
                                        <option value="{{$test->lesson->subject->id}}">{{$test->lesson->subject->name}}</option>
                                        <option value="">--------------------------</option>
                                    @endif
                                    @foreach(Auth::user()->subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                @endif
                            <div class="col-md-6">
                                <label for="lesson">Lesson Name: <span class="text-danger">*</span></label>
                                <select name="lesson" id="lesson" class="form-control">
                                    @if($test->lesson_id != null)
                                        <option value="{{$test->lesson->id}}">{{$test->lesson->title}}</option>
                                    @endif

                                </select>
                            
                            </div>
                        </div>
                    </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="name">Test name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{$test->name}}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date">End Date: </label>
                            <input type="date" name="end_date" id="end_date" class="form-control" value="{{$test->end_date}}">
                        </div>
                        <div class="col-md-3">
                            <label for="duration">Duration (Minutes): </label>
                            <input type="number" name="duration" id="duration" class="form-control" value="{{$test->duration}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        
                        <div class="col-md-12">
                        <label for="description">Description </label>
                        <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{$test->description}}</textarea>
                        </div>
                        
                       
                    </div>
                </div>
               
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('tests')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success btn-block label-left" onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @include('home.test.script')


</x-master-layout>