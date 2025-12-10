<!-- Edit Village Model -->
<div class="modal animated bounceInUp small-modal" id="editVillage{{$village->id}}" tabindex="-1"  role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-primary">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="text-danger">×</span>
				</button>
				<h4 class="modal-title" id="mySmallModalLabel">Edit Village</h4>
			</div>
            <form action="{{\LaravelLocalization::localizeURL('village/update'.$village->id)}}" method="POST">
            @csrf
			<div class="modal-body" style="padding:10px;">
              
                <div class="row">
					<div class="col-md-12">
						<label for="edit_province">Province Name: <span class="text-danger">*</span></label>
						<select name="edit_province" id="edit_province" class="form-control" onchange="get_EditDistrict();">
							<option value="{{ $village->district->province->id }}">{{ $village->district->province->name}}</option>
							<option value="">------------------</option>
							@foreach($provinces as $province)
								<option value="{{$province->id}}">{{$province->name}}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<label for="edit_district">District</label>
						<select name="edit_district" id="edit_district" class="form-control">
							<option value="{{$village->district_id}}">{{$village->district->name}}</option>
						</select>
					</div>
				</div>
				
				<div class="row">
                    <div class="col-md-12">
                        <label for="edit_village">Village name: <span class="text-danger">*</span></label>
                        <input type="text" name="edit_village" id="edit_village" value="{{$village->village}}" class="form-control">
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