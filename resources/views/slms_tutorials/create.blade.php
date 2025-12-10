<!-- Create Tutoraial Model -->
<div class="modal animated bounceInUp small-modal" id="createTutoraial" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Create Tutoraial</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('province/store')}}" method="POST">
            @csrf
			<div class="modal-body">
              
                
				<div class="row">
                    <div class="col-md-12">
                        <label for="name">Tutoraial name: <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control">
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