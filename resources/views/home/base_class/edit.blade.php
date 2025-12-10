<x-master-layout>

<div class="card">
    <div class="card-header">Edit Base Class</div>
    <form action="{{\LaravelLocalization::localizeURL('base_class/update'.$base_class->id)}}" method="POST" id="edit_class_form">
            @csrf
			<div class="card-body" style="padding: 10px;">
              
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="school">School Name: <span class="text-danger">*</span></label>
                            <select name="school" id="edit_base_class_school" class="form-control">
                                <option value="{{$base_class->id}}" >{{$base_class->school->name}}</option>
                                <option value="">------------------------------</option>
                                @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                    @foreach($schools as $school)
                                        <option value="{{$school->id}}">{{$school->name}}</option>
                                    @endforeach
                                @elseif(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                                    <option value="{{Auth::user()->school_id}}">{{Auth::user()->school->name }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="name">Base Class Name: <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_base_class_name" value="{{$base_class->name}}" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                <div class="col-md-12">
                        <div class="col-md-12">
                            <label for="school">Description: <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{$base_class->description}}</textarea>
                        </div>
                        
                    </div>
                </div>
                
             
			</div>
			<div class="card-footer">
                <div class="col-md-8"></div>
                
                <div class="col-md-2">
                     <a href="{{route('base_classes')}}" class="btn btn-secondary btn-block" ><i class="fa fa-close"></i> Close</a>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success btn-block"><i class="fa fa-save"></i> Save</button>
                </div>
		    </div>
         </form>
</div>
</x-master-layout>