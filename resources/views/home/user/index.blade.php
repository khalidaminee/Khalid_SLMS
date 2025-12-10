<x-master-layout>
    <div class="container">
        <!-- Filter Data -->
        <div class="box box-block bg-white" >
            <div class="card-header"><h5>User Filteration</h5></div>
            <form action="{{route('users')}}" method="get" style="padding-top: 5px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <label for="utype">User Type: </label>
                            @if( request()->query('utype') == "student" ? 'selected' : '')
                                <label for="">Correct</label>
                            @else
                                <label for="">Incorrect</label>
                            @endif
                            <select name="utype" id="utype" class="form-control">
                                <option value="">Select User Type</option>
                                <option value="student" {{request()->query('utype') == "student" ? "selected" : ""}} >Student</option>
                                <option value="teacher" {{request()->query('utype') == "teacher" ? "selected" : ""}} >Teacher</option>
                                <option value="admin"  {{request()->query('utype') == "admin" ? "selected" : ""}} >Administrator</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="gender">Gender: </label>
                            <select name="gender" id="gender" class="form-control">
                                <option value="">Select User Gender</option>
                                <option value="Male" {{request()->query('gender') == "Male" ? "selected" : ""}} >Male</option>
                                <option value="Female" {{request()->query('gender') == "Female" ? "selected" : ""}} >Female</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <label for="filter_school">School Name: </label>
                            <select name="filter_school" id="filter_school" class="form-control for-control-primary" onchange="get_FilterUserBaseClass()">
                                <option value="">Select School Name</option>
                                @if(Auth::user()->school_id != null && Auth::user()->utype == 'admin')
                                    <option value="{{Auth::user()->school->id}}">{{ Auth::user()->school->name }}</option>
                                @elseif(Auth::user()->school_id == null && Auth::user()->utype == 'admin')
                                    @foreach($schools as $school)
                                        <option value="{{$school->id}}" {{request()->query('filter_school') == $school->id ? "selected" : ""}}>{{$school->name}}</option>
                                    @endforeach
                                @endif
        
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="filter_baseClass">Base Class Name: </label>
                            <select name="filter_baseClass" id="filter_baseClass" class="form-control form-control-primary" onchange="get_FilterUserSubClass()">
            
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="filter_subClass">Sub Class Name: </label>
                            <select name="filter_subClass" id="filter_subClass" class="form-control form-control-primary" >
        
                            </select>
                        </div>
                        
                    </div>
                </div>
                <div class="row" style="padding-top: 20px;">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('users')}}" class="btn btn-secondary btn-block"><span class="fa fa-trash"></span> Clear Filter</a>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>   
            <div>
                <a href="{{url('user/create')}}" class="btn btn-success">
                    <i class="fa fa-plus"></i> Register New User
                </a>
        
            </div>
            
        <div class="card">
            <div class="card-header">Users</div>
            <div class="card-body" style="padding: 15px;">
            <table class="table responsive" id="table-1">
                    <thead>
                        
                        <th>ID</th>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>User Type</th>
                        <th>Gender</th>
                        <th>School</th>
                        <th>Class</th>
                        <th>Image</th>
                        <th>Created Date</th>
                        <th>Operations</th>
        
                        
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                                <tr>
                                    <td>{{$user->id}}</td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->father}}</td>
                                    <td>{{$user->utype}}</td>
                                    <td>{{$user->gender}}</td>
                                    
                                    <td>
                                        @if($user->school_id != null)
                                            {{$user->school->name}}
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->class_id != null)
                                            {{$user->class->name}}
                                        @endif
                                    </td>
                                    
                                    <td>
                                        <a href="{{ asset('ProfileImages/'.$user->profile_photo_path)}}">
                                            <img class="img-fluid b-a-radius" src="{{ asset('ProfileImages/thumbnils/'.$user->profile_photo_path)}}" width="80px">
                                        </a>
                                    </td>
                                    <td>{{date('M j, Y h:ia', strtotime($user->created_at))}}</td>
                                    <td>
                                        <a href="{{url('user/show'.$user->id)}}" class="btn btn-purple" ><i class="fa fa-eye"></i></a>
                                        <a href="{{url('user/edit'.$user->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                        <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteUser{{$user->id}}" ><i class="fa fa-trash"></i></button>
                                    </td>
                                @include('home.user.delete')
                                </tr>
                            @endif
                            @if(Auth::user()->utype == "admin" && Auth::user()->school_id != null && Auth::user()->school_id == $user->school_id)
                                <tr>
                                    <td>{{$user->id}}</td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->father}}</td>
                                    <td>{{$user->utype}}</td>
                                    <td>{{$user->gender}}</td>
                                    
                                    <td>
                                        @if($user->school_id != null)
                                            {{$user->school->name}}
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->class_id != null)
                                            {{$user->class->name}}
                                        @endif
                                    </td>
                                    
                                    <td>
                                        <a href="{{ asset('ProfileImages/'.$user->profile_photo_path)}}">
                                            <img class="img-fluid b-a-radius" src="{{ asset('ProfileImages/thumbnils/'.$user->profile_photo_path)}}" width="80px">
                                        </a>
                                    </td>
                                    <td>{{date('M j, Y h:ia', strtotime($user->created_at))}}</td>
                                    <td>
                                        <a href="{{url('user/show'.$user->id)}}" class="btn btn-purple" ><i class="fa fa-eye"></i></a>
                                        <a href="{{url('user/edit'.$user->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                        <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteUser{{$user->id}}" ><i class="fa fa-trash"></i></button>
                                    </td>
                                @include('home.user.delete')
                                </tr>
                            @endif
                            
                        @empty
                            <div class="alert alert-danger">No record found for this query.</div>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        
        @include('home.user.script')

    </div>

</x-master-layout>