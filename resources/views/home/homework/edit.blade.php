<x-master-layout>
    <div class="card">
        <div class="card-header">Edit Homework Form</div>
        <form action="{{\LaravelLocalization::localizeURL('homework/update'.$homework->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="padding: 15px;">
                @if(Auth::user()->utype == "admin")
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                        <label for="school">School Name: <span class="text-danger">*</span></label>
                            <select name="school" id="school" class="form-control" onchange="get_TestBaseClass()">
                                @if($homework->lesson_id != null)
                                    <option value="{{$homework->lesson->subject->base_class->school->id}}">{{$homework->lesson->subject->base_class->school->name}}</option>
                                    <option value="">-------------------------------</option>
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
                                @if($homework->lesson_id != null)
                                    <option value="{{$homework->lesson->subject->base_class->id}}">{{$homework->lesson->subject->base_class->name}}</option>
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
                                @if($homework->lesson_id != null)
                                    <option value="{{$homework->lesson->subject->id}}">{{$homework->lesson->subject->name}}</option>
                                @endif
                            </select>
                        </div>
                @endif
                <!-- Teacher Part -->
                @if(Auth::user()->utype == "teacher")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <label for="subject">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control" onchange="get_TestLesson()">
                                    @if($homework->lesson_id != null)
                                        <option value="{{$homework->lesson->subject->id}}">{{$homework->lesson->subject->name}}</option>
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
                                @if($homework->lesson_id != null)
                                    <option value="{{$homework->lesson->id}}">{{$homework->lesson->title}}</option>
                                @endif

                            </select>
                           
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="title">Homework Title: <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" value="{{$homework->title}}">
                        </div>
                        <div class="col-md-6">
                            <label for="end_date">End Date: <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="end_date" class="form-control" value="{{$homework->end_date}}">
                        </div>
                       
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        
                        <div class="col-md-12">
                        <label for="description">Description: <span class="text-danger">*</span> </label>
                        <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{$homework->description}}</textarea>
                        </div>
                        
                       
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="file">File: </label>
                            <input type="file" name="file" id="file" class="form-control">
                        </div>
                        <div class="col-md-6">
                            @if($homework->extension == 'pdf')
                                <img src="{{asset('icons/pdf_64px.png')}}" alt="{{$homework->name}}"  width="100px;">
                            @elseif($homework->extension == 'docx' || $homework->extension == 'doc')
                                <img src="{{asset('icons/word_48px.png')}}" alt="{{$homework->name}}"  width="100px;">
                            @elseif($homework->extension == 'xls' || $homework->extension == 'xlsx' )
                                <img src="{{asset('icons/excel_48px.png')}}" alt="{{$homework->name}}"  width="100px;">
                            @elseif($homework->extension == 'avi' || $homework->extension == 'mp4' )
                                <img src="{{asset('icons/vidow_64px.png')}}" alt="{{$homework->name}}"  width="100px;">
                            @elseif($homework->extension == 'mp3' || $homework->extension == 'mp4' )
                                <img src="{{asset('icons/mp3_40px.png')}}" alt="{{$homework->name}}"  width="100px;">
                            @else
                                <img src="{{asset('icons/file_48px.png')}}" alt="{{$homework->name}}"  width="100px;">
                            @endif
                            {{$homework->file}}
                        </div>
                    </div>
                </div>
               
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('homeworks')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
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