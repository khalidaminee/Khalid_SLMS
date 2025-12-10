<x-master-layout>
    <div class="card">
        <div class="card-header">Edit Sub Class Form</div>
        <form action="{{\LaravelLocalization::localizeURL('sub_class/update'.$sub_class->id)}}" method="POST">
            @csrf
			<div class="card-body" style="padding: 10px;">
              
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="school">School Name: <span class="text-danger">*</span></label>
                            <select name="school" id="school" class="form-control" onchange="get_createSubClass()">
                                <option value="{{$sub_class->base_class->school->id}}">{{$sub_class->base_class->school->name}}</option>
                                <option value="">-------------------</option>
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
                            <label for="base_class">Base Class Name: <span class="text-danger">*</span></label>
                            <select name="base_class" id="base_class" class="form-control">
                                <option value="{{$sub_class->base_class->id}}">{{$sub_class->base_class->name}}</option>
                            </select>
                        </div>
                    </div>
                </div>
                
				<div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="name">Sub Class Name: <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="{{$sub_class->description}}">
                        </div>
                      
                    </div>
                </div>
               
                
			</div>
			<div class="card-footer">
                <div class="col-md-12">
                    <div class="col-md-8"></div>
                    <div class="col-md-2">
                        <a href="{{route('sub_classes')}}" class="btn btn-secondary btn-block" ><i class="fa fa-close"></i> Close</a>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Save</button>
                    </div>
                </div>
		    </div>
         </form>
    </div>
    @include('home.sub_class.script')
</x-master-layout>
