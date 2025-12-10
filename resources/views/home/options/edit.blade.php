<x-master-layout>
    <div class="card">
        <div class="card-header">Edit Option Form</div>
        <form action="{{\LaravelLocalization::localizeURL('option/update'.$option->id)}}" method="POST">
            @csrf
            <div class="card-body" style="padding: 15px;">
                @if(Auth::user()->utype == "amdin")
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                        <label for="school">School Name: <span class="text-danger">*</span></label>
                            <select name="school" id="school" class="form-control" onchange="get_TestBaseClass()">
                                @if($option->question_id != null)
                                    <option value="{{$option->question->test->lesson->subject->base_class->school->id}}">{{$option->question->test->lesson->subject->base_class->school->name}}</option>
                                @endif
                                @foreach($schools as $school)
                                    <option value="{{$school->id}}">{{$school->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="base_class">Base Class Name: <span class="text-danger">*</span></label>
                            <select name="base_class" id="base_class" class="form-control" onchange="get_TestSubject()">
                                @if($option->question_id != null)
                                    <option value="{{$option->question->test->lesson->subject->base_class->id}}">{{$option->question->test->lesson->subject->base_class->name}}</option>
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
                                @if($option->question_id != null)
                                    <option value="{{$option->question->test->lesson->subject->id}}">{{$option->question->test->lesson->subject->name}}</option>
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
                                    @if($option->question_id != null)
                                        <option value="{{$option->question->test->lesson->subject->id}}">{{$option->question->test->lesson->subject->name}}</option>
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
                                @if($option->question_id != null)
                                    <option value="{{$option->question->test->lesson->id}}">{{$option->question->test->lesson->title}}</option>
                                @endif

                            </select>
                           
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="test">Test name <span class="text-danger">*</span></label>
                            <select name="test" id="test" class="form-control" onchange="get_Question()">
                                @if($option->question_id != null)
                                    <option value="{{$option->question->test->id}}">{{$option->question->test->name}}</option>
                                @endif

                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="question">Question: <span class="text-danger">*</span></label>
                            <select name="question" id="question" class="form-control">
                                @if($option->question_id != null)
                                    <option value="{{$option->question->id}}">{{$option->question->question}}</option>
                                @endif

                            </select>
                        </div>
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="option">Option: <span class="text-danger">*</span></label>
                            <textarea name="option" id="option" cols="30" rows="4" class="form-control">
                                {{$option->question_option}}
                            </textarea>
                        </div>
                        <div class="col-md-6">
                            <h6>Correct / Incorrect: </h6>
                            <input type="hidden" name="correct" id="correct" value="0">
                            <input type="checkbox" name="correct" id="correct" value="1" 
                            @if($option->correct == 1)
                                checked
                            @endif
                            > Correct
                        </div>
                    </div>
                </div>
               
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('options')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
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