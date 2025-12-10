<x-master-layout>
    
<div class="card">
    <div class="card-header text-black"><h5>User Registration Form</h5></div>
    <form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('user/store')}}" method="POST" enctype="multipart/form-data" 
    data-parsley-validate="">
        @csrf
        <div class="card-body" style="padding: 10px;">
        
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"  id="nameRequired"><i class="ti-user"></i></div>
                                <input type="text" name="name" id="name" class="form-control" placeholder=" Name " data-parsley-required minlength="3" >
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                <input type="text" name="lastname" id="lastname" class="form-control" placeholder=" Lastname">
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
                                <input type="text" name="father" id="father" class="form-control" placeholder=" Father Name" data-parsley-required minlength="3">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-email"></i></div>
                                <input type="text" name="grandFather" id="grandFather" class="form-control" placeholder=" Grand Father Name">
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
                                <input type="email" name="email" id="email" class="form-control" placeholder=" Email" data-parsley-required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-user"></i></div>
                                <div class="radio-group" data-parsley-required>
                                    <label class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="male" value="Male" data-parsley-required> Male
                                    </label>
                                    <label class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="female" value="Female" data-parsley-required confirm> Female
                                    </label>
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
                                <div class="input-group-addon text-primary"><i class="ti-key"></i></div>
                                <input type="password" name="password" id="password" class="form-control" placeholder=" Password" data-parsley-required >
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-key"></i></div>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder=" Password Confirmation" data-parsley-required >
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
                                <select name="utype" id="utype" class="form-control" data-parsley-required>
                                    <option value="student" selected>student</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><label for="number"><i class="fa fa-volume-control-phone"></i> (+93)</label></div>
                                <input type="number" name="phone" id="phone" class="form-control" placeholder=" 7xxxxxxxx" data-parsley-length="[9, 9]">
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
                                    <label for="school"> <i class="fa fa-university text-primary"></i> School Name: </label>
                                    <select name="school" id="school" class="form-control" onchange="get_user_class()">
                                       <option value="">Select School</option>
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
                                    <label for="base_class"><i class="fa fa-suitcase text-primary"></i> Base Class Name: </label>
                                    <select name="base_class" id="base_class" class="form-control" onchange="get_user_subClass()">
                                       
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="sub_class">Sub Class Name: </label>
                                    <select name="sub_class" id="sub_class" class="form-control">
                                     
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
                        <h6><i class="fa fa-map-marker text-primary"> </i> Main Address</h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="province">Province Name: </label>
                                    <select name="province" id="province" class="form-control" onchange="get_user_district()">
                                       <option value="">Select Province</option>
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
                                       
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="village">Vilage Name: </label>
                                    <select name="village" id="village" class="form-control">
                                     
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
                        <h6><i class="fa fa-map-marker text-primary"> </i> Current Address</h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="province">Province Name: </label>
                                    <select name="current_province" id="current_province" class="form-control" onchange="get_user_current_district()">
                                       <option value="">Select Province</option>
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
                                       
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="input-group">
                                    <label for="current_village">Current village Name: </label>
                                    <select name="current_village" id="current_village" class="form-control">
                                     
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
                                <div class="input-group-addon text-primary"><i class="ti-calendar text-primary"></i></div>
                                <input type="date" name="birth_date" id="birth_date" class="form-control" placeholder=" Birth Date">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon text-primary"><i class="ti-image"></i></div>
                                <input type="file" name="image" id="image" class="bg-purple form-control" >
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
                        <button class="btn btn-success btn-block label-left"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>


@include('home.user.script')

</x-master-layout>