<!-- Delete Teacher from Subject Model -->
<div class="modal animated bounceInUp small-modal" id="deleteTeacher{{$teacher->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-danger">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Remove Teacher From Subject</h4>
			</div>
            
			<div class="modal-body">
				<div class="row">
                    <div class="col-md-12">
						<h6>Subject Name: {{$subject->name}}</h6>
						<h6 for="">Teacher Name: {{$teacher->name}}</h6>
                        <h5>Are sure want to remove this teacher form subject?</h5>
                    </div>
                </div>
                
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> No</button>
                <a href="{{\LaravelLocalization::localizeURL('subject/deleteTeacher/'.$teacher->id.'/'.$subject->id)}}" class="btn btn-primary"><i class="fa fa-save"></i> Yes</a>
		    </div>
       
	    </div>
    </div>
</div>