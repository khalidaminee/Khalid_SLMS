<!-- Create School Model -->
<div class="modal animated bounceInUp small-modal" id="createSchool" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Create School</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('school/store')}}" method="POST" data-parsley-validate="">
            @csrf
			<div class="modal-body">
				<div class="row">
                    <div class="col-md-12">
                        <label for="name">School Name: <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" data-parsley-required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="location">Location:</label>
                        <input type="text" name="location" id="location" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="description">Description:</label>
                        <textarea name="description" id="description" cols="30" rows="10" class="form-control"></textarea>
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