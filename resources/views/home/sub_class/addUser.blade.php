<!-- Add new student to class,  Model -->
<div class="modal animated bounceInUp small-modal" id="addStudentToClass" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Add Student To {{$sub_class->name}}</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('sub_class/addStudent'.$sub_class->id)}}" method="POST">
               @csrf
                <div class="modal-body">
                
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-6">
                               <label for="school">School Name: <span class="text-danger">*</span></label>
                                <select name="school" id="school" class="form-control" onchange="get_StudentsListToAdd()">
                                    <option value="">Select School Name</option>
                                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                        @foreach($schools as $school)
                                            <option value="{{$school->id}}">{{$school->name}}</option>
                                        @endforeach
                                    @elseif(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                                        <option value="{{Auth::user()->school_id}}">{{Auth::user()->school->name }}</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="student">Student Name: <span class="text-danger">*</span></label>
                                <select name="student" id="student" class="form-control" required>
                                   
                                </select>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save</button>
                </div>
           </form>
	    </div>
    </div>
</div>