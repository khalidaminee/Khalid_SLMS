<!-- Create Lesson Model -->
<div class="modal animated bounceInUp small-modal" id="createLesson" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Create Lesson</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('lesson/store')}}" method="POST" enctype="multipart/form-data">
               @csrf
                <div class="modal-body">
                    @if(Auth::user()->utype == "admin")
                        <div class="row">
                            <div class="col-md-12">
                                <label for="school">School Name: <span class="text-danger">*</span></label>
                                <select name="school" id="school" class="form-control" onchange="get_LessonBaseClass()">
                                    <option value="">Select School Name</option>
                                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                        @foreach($schools as $school)
                                            <option value="{{$school->id}}">{{$school->name}}</option>
                                        @endforeach
                                    @else
                                        <option value="{{Auth::user()->school_id}}">{{Auth::user()->school->name }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label for="base_class">Base Class Name: <span class="text-danger">*</span></label>
                                <select name="base_class" id="base_class" class="form-control" onchange="get_LessonSubject()">

                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                            <label for="subject">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control">

                                </select>
                            </div>
                        </div>
                    @endif
                    <!-- teacher part -->
                    @if(Auth::user()->utype == "teacher")
                        <div class="row">
                            <div class="col-md-12">
                            <label for="subject">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control">
                                    <option value="">Select Subject From List</option>
                                    @foreach(Auth::user()->subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-12">
                            <label for="title">Lesson Title: <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control">
                        </div>
                    </div>
                
                    <div class="row">
                        <div class="col-md-12">
                            <label for="full_text">Text: <span class="text-danger">*</span></label>
                            <textarea name="full_text" id="ckeditor" cols="30" rows="5" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="page">Page Number: <span class="text-danger">*</span></label>
                            <input type="number" name="page" id="page" class="form-control">
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label for="start_date">Start Date:</label>
                            <input type="date" name="start_date" id="start_date" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="image">Image:</label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                    </div>
                   
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secandary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save</button>
                </div>
           </form>
	    </div>
    </div>
</div>