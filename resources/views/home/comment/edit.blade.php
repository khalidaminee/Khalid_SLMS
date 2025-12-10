<!-- Edit Comment Model -->
<div class="modal animated bounceInUp small-modal" id="editComment{{$comment->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-primary">
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
				<h5 class="modal-title" id="mySmallModalLabel">{{ \LaravelLocalization::transRoute('message.edit_comment') }}</h5>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('comment/update'.$comment->id)}}" method="POST">
            @csrf
			<div class="modal-body" style="padding:10px;">
              
                
				<div class="row">
                    <div class="col-md-12 has-success">
                        <label for="comment">{{ \LaravelLocalization::transRoute('message.comment') }}: <span class="text-danger">*</span></label>
                        <textarea name="comment" id="comment" cols="30" rows="4" class="form-control form-control-success" placeholder="Write your comment here ..." >
							{{$comment->comment}}
						</textarea>
                    </div>
                </div>
               
                
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> {{ \LaravelLocalization::transRoute('message.cancel') }}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ \LaravelLocalization::transRoute('message.save') }}</button>
		    </div>
         </form>
	    </div>
    </div>
</div>