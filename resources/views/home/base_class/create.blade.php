<!-- Create BaseClass Model -->
<div class="modal animated bounceInUp small-modal" id="createBaseClass" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-success">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Create Base Class</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('base_class/store')}}" method="POST">
            @csrf
			<div class="modal-body">
              
                <div class="row">
                    <div class="col-md-12">
                        <label for="school">School Name: <span class="text-danger">*</span></label>
                        <select name="school" id="school" class="form-control">
                            <option value="">Select School Name</option>
                            @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                @foreach($schools as $school)
                                    <option value="{{$school->id}}">{{$school->name}}</option>
                                @endforeach
                            @elseif(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                                <option value="{{Auth::user()->school_id}}">{{Auth::user()->school->name }}</option>
                            @endif
                        </select>
                    </div>
                </div>
				<div class="row">
                    <div class="col-md-12">
                        <label for="name">Base Class Name: <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control">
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
                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
		    </div>
         </form>
	    </div>
    </div>
</div>