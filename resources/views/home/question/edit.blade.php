<x-master-layout>
    <div class="card">
        <div class="card-header">Edit Question Form</div>
        <form action="{{\LaravelLocalization::localizeURL('question/update'.$question->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="padding: 15px;">
                @if(Auth::user()->utype == "admin")
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                        <label for="school">School Name: <span class="text-danger">*</span></label>
                            <select name="school" id="school" class="form-control" onchange="get_TestBaseClass()">
                                @if($question->test_id != null)
                                    <option value="{{$question->test->lesson->subject->base_class->school->id}}">{{$question->test->lesson->subject->base_class->school->name}}</option>
                                    <option value="">-------------------------</option>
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
                                @if($question->test_id != null)
                                    <option value="{{$question->test->lesson->subject->base_class->id}}">{{$question->test->lesson->subject->base_class->name}}</option>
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
                                @if($question->test_id != null)
                                    <option value="{{$question->test->lesson->subject->id}}">{{$question->test->lesson->subject->name}}</option>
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
                                    @if($question->test_id != null)
                                        <option value="{{$question->test->lesson->subject->id}}}">{{$question->test->lesson->subject->name}}</option>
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
                                <select name="lesson" id="lesson" class="form-control" onchange="get_Test()">
                                    @if($question->test_id != null)
                                        <option value="{{$question->test->lesson->id}}">{{$question->test->lesson->title}}</option>
                                    @endif

                                </select>
                            
                            </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="test">Test name <span class="text-danger">*</span></label>
                            <select name="test" id="test" class="form-control">
                                @if($question->test_id != null)
                                    <option value="{{$question->test->id}}">{{$question->test->name}}</option>
                                @endif

                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="score">Question Score: <span class="text-danger">*</span></label>
                            <input type="number" name="score" id="score" class="form-control" value="{{$question->score}}">
                        </div>
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-12">
                            <label for="question">Question: <span class="text-danger">*</span></label>
                            <textarea name="question" id="question" cols="30" rows="4" class="form-control">
                                {{$question->question}}
                            </textarea>
                        </div>
                      
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                    <div class="col-md-6">
                            <label for="image">Question Image: </label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <div style="padding-top: 5px;">
                                @if($question->image != '')
                                    <img src="{{asset('QuestionImages/thumbnils/'.$question->image)}}"alt="{{$question->image}}">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
               
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('questions')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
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