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
                
                    
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="subject" value="{{$subject->id}}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="title">Lesson Title: <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control">
                        </div>
                    </div>
                
                    <div class="row">
                        <div class="col-md-12">
                            <label for="full_text">Text: <span class="text-danger">*</span></label>
                            <textarea name="full_text" id="full_text" cols="30" rows="5" class="form-control"></textarea>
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