<x-master-layout>
    <div class="card">
        <div class="card-header"><b>Edit Lesson Form</b></div>
        <form action="{{\LaravelLocalization::localizeURL('lesson/update'.$lesson->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="padding: 15px;">
                @if(Auth::user()->utype == "admin")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                            <label for="school">School Name: <span class="text-danger">*</span></label>
                                <select name="school" id="school" class="form-control" onchange="get_LessonBaseClass()">
                                    @if($lesson->subject_id != null)
                                        <option value="{{$lesson->subject->base_class->school->id}}">{{$lesson->subject->base_class->school->name}}</option>
                                        <option value="">---------------------------------</option>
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
                                <select name="base_class" id="base_class" class="form-control" onchange="get_LessonSubject()">
                                    @if($lesson->subject_id != null)
                                        <option value="{{$lesson->subject->base_class->id}}">{{$lesson->subject->base_class->name}}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <label for="name">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control">
                                    @if($lesson->subject_id != null)
                                        <option value="{{$lesson->subject->id}}">{{$lesson->subject->name}}</option>
                                    @endif
                                </select>
                            </div>
                @endif
                <!-- teacher part -->
                @if(Auth::user()->utype == "teacher")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <label for="name">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control">
                                    @if($lesson->subject_id != null)
                                        <option value="{{$lesson->subject->id}}">{{$lesson->subject->name}}</option>
                                        <option value="">----------------</option>
                                    @endif
                                    @foreach(Auth::user()->subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                @endif
                            <div class="col-md-6">
                            <label for="title"> Lesson Title: <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" value="{{$lesson->title}}">
                            
                            </div>
                        </div>
                    </div>
                <div class="row">
                    <div class="col-md-12">
                        
                        <div class="col-md-12">
                        <label for="full_text">Lesson Text <span class="text-danger">*</span></label>
                        <textarea name="full_text" id="ckeditor" cols="30" rows="10" class="form-control">{{$lesson->full_text}}</textarea>
                        </div>
                        
                       
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="page">Page Number: <span class="text-danger">*</span></label>
                            <input type="number" name="page" id="page" class="form-control" value="{{$lesson->page}}">
                        </div>
                        <div class="col-md-6">
                            <label for="start_date">Start Date: </label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="{{$lesson->start_date}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="image">Image</label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                        <div class="col-md-6">
                          
                            <img src="{{asset('LessonImages/thumbnils/'.$lesson->image)}}" alt="{{$lesson->image}}" width="200px" style="padding: 5px;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('lessons')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success btn-block label-left" onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @include('home.lesson.script')

</x-master-layout>