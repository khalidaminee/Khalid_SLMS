<!-- Create Question Model -->
<div class="modal animated bounceInUp small-modal" id="createOption" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Create Option</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('option/store')}}" method="POST">
               @csrf
                <div class="modal-body">
                    @if(Auth::user()->utype == "admin")
                        <div class="row">
                            <div class="col-md-12">
                                <label for="school">School Name: <span class="text-danger">*</span></label>
                                <select name="school" id="school" class="form-control" onchange="get_TestBaseClass()">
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
                     <!-- teacher part -->
                     @if(Auth::user()->utype == "teacher")
                        <div class="row">
                            <div class="col-md-12">
                            <label for="subject">Subject Name: <span class="text-danger">*</span></label>
                                <select name="subject" id="subject" class="form-control" onchange="get_TestLesson()" >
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
                            <select name="lesson" id="lesson" class="form-control" onchange="get_Test()">

                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="test">Test Name: <span class="text-danger">*</span></label>
                             <select name="test" id="test" class="form-control" onchange="get_Question()">

                            </select>
                        </div>
                    </div>
                
                    
                    <div class="row">
                        <div class="col-md-12">
                            <label for="question">Question: <span class="text-danger"> *</span></label>
                            <select name="question" id="question" class="form-control">

                            </select>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label for="option">Question Option: <span class="text-danger"> *</span></label>
                            <textarea name="option" id="option" cols="30" rows="4" class="form-control"></textarea>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="correct" id="correct" value="0">
                            <input type="checkbox" name="correct" id="correct" value="1"> Correct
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