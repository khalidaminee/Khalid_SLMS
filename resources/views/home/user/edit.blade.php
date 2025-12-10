<x-master-layout>
    
<div class="card">
    <div class="card-header">User Registration Form</div>
    <form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('user/update'.$user->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body" style="padding: 10px;">
        
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                <input type="text" name="name" id="name" class="form-control" value="{{$user->name}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                <input type="text" name="lastname" id="lastname" class="form-control" value="{{$user->lastname}}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                <input type="text" name="father" id="father" class="form-control" value="{{$user->father}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                <input type="text" name="grandFather" id="grandFather" class="form-control" 
                                value="<?php $user->grandFather != null ? $user->grandFather : '' ?>"  placeholder="Grand Father Name">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                @if($user->gender == "Male")
                                    <label class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="Male" value="Male" checked > Male
                                    </label>
                                    
                                    <label class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="Female" value="Female" > Female
                                    </label>
                                @else
                                    <label class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="Male" value="Male"  > Male
                                    </label>
                                    
                                    <label class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="Female" value="Female" checked> Female
                                    </label>
                                @endif
                              
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                <select name="utype" id="utype" class="form-control">
                                    @if($user->utype == "student")
                                    <option value="student" selected>student</option>
                                    @elseif($user->utype == "teacher")
                                    <option value="teacher" selected>Teacher</option>
                                    @elseif($user->utype == "admin")
                                    <option value="admin" selected>Administrator</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><label for="number">(+93)</label></div>
                                <input type="number" name="phone" id="phone" class="form-control" value="<?php $user->phone != null ? $user->phone : '' ?>"   placeholder=" 7xxxxxxxx">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box" style="padding: 10px;">
                <div class="row" style="padding: 10px;">
                    <div class="alert-warning" >
                    For Super Admin no need , For School admin select schoool name, Teacher must be part of one of the schools and For Student must select both school and class name. 
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="school">School Name: </label>
                                    <select name="school" id="school" class="form-control" onchange="get_user_class()">
                                    @if($user->school_id != null)
                                       <option value="{{$user->school_id}}">{{$user->school->name}}</option>
                                       <option value="">------------</option>
                                    @else
                                        <option value="">Select School</option>
                                    @endif
                                    <!-- check admin whether supper admin or school admin -->
                                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                        @foreach($schools as $school)
                                                <option value="{{$school->id}}">{{$school->name}}</option>
                                        @endforeach
                                    @elseif(Auth::user()->utype == "admin" && Auth::user()->school_id != null)
                                        <option value="{{ Auth::user()->school_id }}">
                                            {{Auth::user()->school->name}}
                                        </option>
                                    @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="base_class">Base Class Name: </label>
                                    <select name="base_class" id="base_class" class="form-control" onchange="get_user_subClass()">
                                    @if($user->class_id != null)
                                       <option value="$user->class->base_class->id">{{$user->class->base_class->name}}</option>
                                    @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="sub_class">Sub Class Name: </label>
                                    <select name="sub_class" id="sub_class" class="form-control">
                                        @if($user->class_id != null)
                                        <option value="{{$user->class_id}}">{{$user->class->name}}</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
           
            <div class="box" style="padding: 10px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="province">Province Name: </label>
                                    <select name="province" id="province" class="form-control" onchange="get_user_district()">
                                    @if($user->village_id != null)
                                        <option value="{{$user->main_village->district->province->id}}">{{$user->main_village->district->province->name}}</option>
                                    @else
                                        <option value="">Select Province</option>
                                    @endif  
                                       @foreach($provinces as $province)
                                            <option value="{{$province->id}}">{{$province->name}}</option>
                                       @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="district">District Name: </label>
                                    <select name="district" id="district" class="form-control" onchange="get_user_village()">
                                    @if($user->village_id != null)
                                        <option value="{{$user->main_village->district->id}}">{{$user->main_village->district->name}}</option>
                                    
                                    @endif  
                                 
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="village">Vilage Name: </label>
                                    <select name="village" id="village" class="form-control">
                                    @if($user->village_id != null)
                                        <option value="{{$user->main_village->id}}">{{$user->main_village->village}}</option>
                                    
                                    @endif 

                                     
                                    </select>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>

            <div class="box" style="padding: 10px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="province">Province Name: </label>
                                    <select name="current_province" id="current_province" class="form-control" onchange="get_user_current_district()">
                                    @if($user->current_village_id != null)
                                        <option value="{{$user->current_village->district->province->id}}">{{$user->current_village->district->province->name}}</option>
                                    @else
                                        <option value="">Select Province</option>
                                    @endif
                                    @foreach($provinces as $province)
                                            <option value="{{$province->id}}">{{$province->name}}</option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="current_district">District Name: </label>
                                    <select name="current_district" id="current_district" class="form-control" onchange="get_user_current_village()">
                                    @if($user->current_village_id != null)
                                    <option value="{{$user->current_village->district->id}}">{{$user->current_village->district->name}}</option>

                                    @endif 
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="current_village">Current village Name: </label>
                                    <select name="current_village" id="current_village" class="form-control">
                                    @if($user->current_village_id != null)
                                    <option value="{{$user->current_village->district->id}}">{{$user->current_village->village}}</option>

                                    @else
                                        <option value="">Select Village</option>
                                    @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-image"></i></div>
                                <input type="file" name="image" id="image" class="form-control" placeholder=" Password">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-10"></div>
                    
                    <div class="col-md-2">
                        <button class="btn btn-success btn-block label-left"onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>

<!-- Email -->
<div class="card">
    <div class="card-header">Change Email</div>
    <form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('user/changeEmail'.$user->id)}}" method="POST">
    @csrf
        <div class="card-body" style="padding: 10px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon text-primary"><i class="ti-email"></i></div>
                                    <input type="text" name="email" id="email" class="form-control" value="{{$user->email}}">
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-10"></div>
                   
                    <div class="col-md-2">
                        <button class="btn btn-success btn-block label-left" onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<!-- Password -->
<div class="card">
    <div class="card-header">Change User Password</div>
    <form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('user/changePassword'.$user->id)}}" method="POST">
    @csrf
        <div class="card-body" style="padding: 10px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon text-primary"><i class="ti-key"></i></div>
                                    <input type="password" name="password" id="password" class="form-control" placeholder=" Password">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon text-primary"><i class="ti-key"></i></div>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder=" Password Confirmation">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-8"></div>
                    <div class="col-md-2">
                        <a href="{{route('users')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success btn-block label-left" onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


@include('home.user.script')
</x-master-layout>