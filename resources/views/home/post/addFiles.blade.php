<!-- Create Add File To Post Model -->
<div class="modal animated bounceInUp small-modal" id="addFileToPost" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">{{ \LaravelLocalization::transRoute('message.add_new_file') }}</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('post/addFiles'.$post->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                
                    
                    <div class="row">
                        <div class="col-md-12">
                            <h6>{{ \LaravelLocalization::transRoute('message.post_title') }}: {{$post->title}}</h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="files">{{ \LaravelLocalization::transRoute('message.post_files') }}: </label>
                            <input type="file" name="files[]" id="files" class="form-control" multiple>
                        </div>
                    </div>
                
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secandary" data-dismiss="modal"><i class="fa fa-close"></i> {{ \LaravelLocalization::transRoute('message.cancel') }}</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> {{ \LaravelLocalization::transRoute('message.save') }}</button>
                </div>
           </form>
	    </div>
    </div>
</div>