<!-- Add Student Homework Score, Model -->
<div class="modal animated bounceInUp small-modal" id="addStudentHomeworkScore{{$result->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Add Score To Student Homework</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('teacher/storeStudentHomeworkScore'.$result->id)}}" method="POST" enctype="multipart/form-data">
               @csrf
                <div class="modal-body" style="padding: 10px;">
                
                    <div class="row">
                        <div class="col-md-12">
                            <label for="score">Homework Score:</label>
                            <input type="number" name="score" id="score" class="form-control">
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