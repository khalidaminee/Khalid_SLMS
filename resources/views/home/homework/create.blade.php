<!-- Create Homework Model -->
<div class="modal animated bounceInUp small-modal" id="createHomework" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Create Homework</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('homework/store')}}" method="POST" enctype="multipart/form-data">
               @csrf
                <div class="modal-body">
                    <!-- Admin Part -->
                    @if(Auth::user()->utype == "admin")
                    <div class="row">
                        <div class="col-md-12">
                            <label for="school">School Name: <span class="text-danger">*</span></label>
                            <select name="school" id="school" class="form-control" onchange="get_TestBaseClass()">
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
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="base_class">Base Class Name: <span class="text-danger">*</span></label>
                            <select name="base_class" id="base_class" class="form-control" onchange="get_TestSubject()">

                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
						<label for="subject">Subject Name: <span class="text-danger">*</span></label>
                            <select name="subject" id="subject" class="form-control" onchange="get_TestLesson()">

                            </select>
                        </div>
                    </div>
                    @endif
                    <!-- Teacher Part -->
                    @if(Auth::user()->utype == "teacher")
                        <div class="row">
                            <div class="col-md-12">
                            <label for="subject">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control" onchange="get_TestLesson()">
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
						<label for="lesson">Lesson Name: <span class="text-danger">*</span></label>
                            <select name="lesson" id="lesson" class="form-control">

                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="title">Homework Title: <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control">
                        </div>
                    </div>
                
                    <div class="row">
                        <div class="col-md-12">
                            <label for="description">Description: </label>
                            <textarea name="description" id="description" cols="30" rows="4" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="file">File: </label>
                            <input type="file" name="file" id="file" class="form-control">
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label for="end_date">End Date:</label>
                            <input type="date" name="end_date" id="end_date" class="form-control">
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