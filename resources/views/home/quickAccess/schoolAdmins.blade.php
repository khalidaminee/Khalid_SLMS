<x-master-layout>
    <div class="container-fluid">
        <div class="card-header">
            <div class="col-md-10 text-uppercase"><h5>SLMS Schools Admins</h5></div>
            <div class="col-md-2">
                <a href="{{ route('quickAccess')}}" class="btn btn-black btn-block">Back</a>
            </div>
        </div>
       <div class="card-body" style="padding-top: 10px;">
            @foreach($schoolAdmins as $schoolAdmin)
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="box box-block tile tile-2  bg-primary  mb-2">
                        <div class="t-icon right"><i class="fa fa-user"></i></div>
                        <div class="t-content">
                            <h6 class="text-uppercase">{{$schoolAdmin->name}}</h6>
                            <span class="mb-1"><a href="{{url('user/show'.$schoolAdmin->id) }}" class="btn btn-primary"><i class="fa fa-eye"></i> View User</a></span>
                        </div>
                    </div>
                </div>
            @endforeach
       </div>
    </div>
</x-master-layout>