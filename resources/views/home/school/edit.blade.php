<!-- Edit School Model -->
<div class="modal animated bounceInUp small-modal" id="editSchool{{$school->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-primary">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Edit School Form</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('school/update'.$school->id)}}" method="POST" id="edit_school_form" data-parsley-validate="">
            @csrf
			<div class="modal-body">
				<div class="row">
                    <div class="col-md-12">
                        <label for="name">School Name: <span class="text-danger">*</span></label>
                        <input type="text" name="name"  class="form-control" id="edit_school_name"value="{{$school->name}}" data-parsley-required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="location">Location:</label>
                        <input type="text" name="location"  class="form-control"  id="edit_school_location" value="{{$school->location}}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="description">Description:</label>
                        <textarea name="description"  cols="30" rows="10" class="form-control" id="edit_school_description"> {{$school->description}}</textarea>
                    </div>
                </div>
			</div>
			<div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
		    </div>
         </form>
	    </div>
    </div>
</div>