<x-master-layout>
    <div class="card">
        <div class="card-header">Edit Subject Form</div>
        <form action="{{\LaravelLocalization::localizeURL('subject/update'.$subject->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="padding: 15px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                        <label for="school">School Name: <span class="text-danger">*</span></label>
                            <select name="school" id="school" class="form-control" onchange="get_subjectBaseClass()">
                                @if($subject->base_class_id != null)
                                    <option value="{{$subject->base_class->school->id}}">{{$subject->base_class->school->name}}</option>
                                    <option value="">------------------------------</option>
                                @endif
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
                                @if($subject->base_class_id != null)
                                    <option value="{{$subject->base_class->id}}">{{$subject->base_class->name}}</option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="name">Subject Name: </label>
                            <input type="text" name="name" id="name" class="form-control" value="{{$subject->name}}">
                        </div>
                        <div class="col-md-6">
                           <label for="slug"> Subject Slug: </label>
                           <input type="text" name="slug" id="slug" class="form-control" value="{{$subject->slug}}">
                           
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        
                        <div class="col-md-12">
                        <label for="description">Description </label>
                        <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{$subject->description}}</textarea>
                        </div>
                        
                       
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="image">Image</label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                        <div class="col-md-6">
                          
                            <img src="{{asset('SubjectImages/thumbnils/'.$subject->image)}}" alt="{{$subject->image}}" width="200px" style="padding: 5px;">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <label for="context_book">Context Book   
                            @if($subject->context_book != "")
                                :{{ $subject->context_book }}
                            @endif</label>
                            <input type="file" name="context_book" id="context_book" class="form-control">
                        </div>
                        <div class="col-md-6">
                        
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('subjects')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success btn-block label-left" onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @include('home.subject.script')
</x-master-layout>