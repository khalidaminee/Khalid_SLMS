<x-master-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="box box-block bg-white tile tile-1 mb-2">
                    <div class="t-icon right"><span class="bg-danger"></span><i class="fa fa-university"></i></div>
                    <div class="t-content">
                        <h6 class="text-uppercase mb-1">Schools</h6>
                        <h1 class="mb-1">{{ count($schools)}}</h1>
                        <span class="text-muted"><a href="{{url('quickAccess/allSchools') }}" class="btn btn-outline-danger btn-block" style="border: none;">See More ...</a></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="box box-block bg-white tile tile-1 mb-2">
                    <div class="t-icon right"><span class="bg-success"></span><i class="ti-bar-chart"></i></div>
                    <div class="t-content">
                        <h6 class="text-uppercase mb-1">Supper Admins</h6>
                        <h1 class="mb-1">{{ count($users->where('utype', 'LIKE', "admin")->where('school_id','=', null)) }}</h1>
                        <span class="text-muted"><a href="{{url('quickAccess/supperAdmins') }}" class="btn btn-outline-success btn-block" style="border: none;">See More ...</a></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="box box-block bg-white tile tile-1 mb-2">
                    <div class="t-icon right"><span class="bg-primary"></span><i class="fa fa-universal-access"></i></div>
                    <div class="t-content">
                        <h6 class="text-uppercase mb-1">School Admins</h6>
                        <h1 class="mb-1">{{ count($users->where('utype', 'LIKE', "admin")->where('school_id','!=', null)) }}</h1>
                        <span class="text-muted"><a href="{{url('quickAccess/schoolAdmins') }}" class="btn btn-outline-primary btn-block" style="border: none;">See More ...</a></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="box box-block bg-white tile tile-1 mb-2">
                    <div class="t-icon right"><span class="bg-warning"></span><i class="ti-receipt"></i></div>
                    <div class="t-content">
                        <h6 class="text-uppercase mb-1">Teachers</h6>
                        <h1 class="mb-1">{{ count($users->where('utype', 'LIKE', "teacher"))}}</h1>
                        <span class="text-muted"><a href="{{url('quickAccess/teachers') }}" class="btn btn-outline-warning btn-block" style="border: none;">See More ...</a></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="box box-block bg-white tile tile-1 mb-2">
                    <div class="t-icon right"><span class="bg-purple"></span><i class="ti-shopping-cart-full"></i></div>
                    <div class="t-content">
                        <h6 class="text-uppercase mb-1">Students</h6>
                        <h1 class="mb-1">{{ count($users->where('utype', 'LIKE', "student"))}}</h1>
                        <span class="text-muted"><a href="{{url('quickAccess/students') }}" class="btn btn-outline-purple btn-block" style="border: none;">See More ...</a></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="box box-block bg-white tile tile-1 mb-2">
                    <div class="t-icon right"><span class="bg-secondary"></span><i class="fa fa-users"></i></div>
                    <div class="t-content">
                        <h6 class="text-uppercase mb-1">Users</h6>
                        <h1 class="mb-1">{{ count($users)}}</h1>
                        <span class="text-muted"><a href="{{url('users') }}" class="btn btn-outline-secondary btn-block" style="border: none;">See More ...</a></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="box box-block bg-white tile tile-1 mb-2">
                    <div class="t-icon right"><span class="bg-black"></span><i class="fa fa-tasks"></i></div>
                    <div class="t-content">
                        <h6 class="text-uppercase mb-1">Posts</h6>
                        <h1 class="mb-1">{{ count($posts)}}</h1>
                        <span class="text-muted"><a href="{{ route('posts') }}" class="btn btn-outline-black btn-block" style="border: none;">See More ...</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-master-layout>