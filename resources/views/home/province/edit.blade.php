<!-- Edit Province Model -->
<div class="modal animated bounceInUp small-modal" id="editProvince{{$province->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-primary">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Edit School Form</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('province/update'.$province->id)}}" method="POST" id="edit_school_form">
            @csrf
			<div class="modal-body">
				<div class="row">
                    <div class="col-md-12">
                        <label for="province_name">Province Name: <span class="text-danger">*</span></label>
                        <input type="text" name="province_name"  class="form-control" id="edit_province_name" value="{{$province->name}}">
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