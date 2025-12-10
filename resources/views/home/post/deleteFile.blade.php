<!-- Delete Post File Model -->

<div class="modal animated bounceInUp small-modal" id="deletePostFile{{$file->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-danger">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel"> {{\LaravelLocalization::transRoute('message.delete_post_file')}}</h4>
			</div>
            
			<div class="modal-body">
				<div class="row">
                    <div class="col-md-12">
						<p> {{ \LaravelLocalization::transRoute('message.file_name')}}: {{ $file->name }}</p>
						<h4>{{ \LaravelLocalization::transRoute('message.delete_post_file_message') }}</h4>
                    </div>
                </div>
                
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> {{ \LaravelLocalization::transRoute('message.cancel') }}</button>
                <a href="{{\LaravelLocalization::localizeURL('delete/postFile'.$file->id)}}" class="btn btn-primary"><i class="fa fa-save"></i> {{ \LaravelLocalization::transRoute('message.save') }}</a>
		    </div>
       
	    </div>
    </div>
</div>
