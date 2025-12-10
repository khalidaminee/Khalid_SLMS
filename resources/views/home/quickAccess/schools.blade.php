<x-master-layout>
    <div class="container-fluid">
        <div class="card-header">
            <div class="col-md-10 text-uppercase"><h5>SLMS Schools</h5></div>
            <div class="col-md-2">
                <a href="{{ route('quickAccess')}}" class="btn btn-black btn-block">Back</a>
            </div>
        </div>
        <div class="card-body" style="padding-top: 10px;">
            @foreach($schools as $school)
                
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="box box-block tile tile-2  bg-danger  mb-2">
                            <div class="t-icon right"><i class="fa fa-university"></i></div>
                            <div class="t-content">
                                <h6 class="text-uppercase">{{$school->name}}</h6>
                                <h6 class="text-uppercase"><small><i class="fa fa-map-marker"></i>  {{$school->location}}</small></h6>
                                <h5 class="mb-1">Admins: {{ count($school->users->where('utype', 'LIKE', "admin")) }}</h5>
                                <h5 class="mb-1">Teachers: {{count($school->users->where('utype', 'LIKE', "teacher")) }}</h5>
                                <h5 class="mb-1">Students: {{ count($school->users->where('utype', 'LIKE', "student")) }}</h5>
                            </div>
                        </div>
                    </div>
                
            @endforeach

        </div>
           
        
    </div>
</x-master-layout>