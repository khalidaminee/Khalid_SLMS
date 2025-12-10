<!-- Add Lesson Files, Model -->
<div class="modal animated bounceInUp small-modal" id="addLessonFiles" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Add Files</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('lesson/addFiles'.$lesson->id)}}" method="POST" enctype="multipart/form-data">
               @csrf
                <div class="modal-body" style="padding: 10px;">
                
                    <div class="row">
                        <div class="col-md-12" >
                            <div class="col-md-12">
                                <label for="name">Files: </label>
                                <input type="file" name="files[]" id="files" class="form-control" multiple required>
                            </div>
                            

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