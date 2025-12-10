<!-- Delete Base Class Model -->
<div class="modal animated bounceInUp small-modal" id="deleteBaseClass{{$base_class->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-danger">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Delete Base Class</h4>
			</div>
            
			<div class="modal-body">
				<div class="row">
                    <div class="col-md-12">
						<label for="">Class Name: {{$base_class->name}}</label>
                        <h4>Are sure want to delete this recored?</h4>
                    </div>
                </div>
                
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> No</button>
                <a href="{{\LaravelLocalization::localizeURL('base_class/delete'.$base_class->id)}}" class="btn btn-primary"><i class="fa fa-save"></i> Yes</a>
		    </div>
       
	    </div>
    </div>
</div>