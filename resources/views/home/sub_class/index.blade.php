<x-master-layout>
    
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createSubClass">
            <i class="fa fa-plus"></i> Create New Sub Class
        </button>

    </div>
    
<div class="card">
    <div class="card-header">All Sub Classes</div>
    <div class="card-body" style="padding: 15px;">
    <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>ID</th>
                    <th>Sub Class Name</th>
                    <th>Base Class Name</th>
                    <th>School Name</th>
                    <th>Created Date</th>
                    <th>Operations </th>
               </tr> 
            </thead>
            <tbody>
                @foreach($sub_classes as $sub_class)
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                        <tr>
                            <td>{{$sub_class->id}}</td>
                            <td>{{$sub_class->name}}</td>
                            <td>{{$sub_class->base_class->name}}</td>
                            <td>{{$sub_class->base_class->school->name}}</td>
                            <td>{{date('M j, Y h:ia', strtotime($sub_class->created_at))}}</td>
                            <td>
                                <a href="{{url('sub_class/viewUsers'.$sub_class->id)}}" title="Students" class="btn btn-purple" ><i class="fa fa-users"></i></a>
                                <a href="{{url('sub_class/edit'.$sub_class->id)}}" title="Edit Record" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                <buutton href="" class="btn btn-danger"  title="Delete Record" data-toggle="modal" data-target="#deleteSubClass{{$sub_class->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            @include('home.sub_class.delete')
                        </tr>
                        
                        
                    @endif
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id != null && Auth::user()->school_id == $sub_class->base_class->school_id)
                        <tr>
                            <td>{{$sub_class->id}}</td>
                            <td>{{$sub_class->name}}</td>
                            <td>{{$sub_class->base_class->name}}</td>
                            <td>{{$sub_class->base_class->school->name}}</td>
                            <td>{{date('M j, Y h:ia', strtotime($sub_class->created_at))}}</td>
                            <td>
                                <a href="{{url('sub_class/viewUsers'.$sub_class->id)}}" title="Students" class="btn btn-purple" ><i class="fa fa-users"></i></a>
                                <a href="{{url('sub_class/edit'.$sub_class->id)}}" title="Edit Record" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                <buutton href="" class="btn btn-danger"  title="Delete Record" data-toggle="modal" data-target="#deleteSubClass{{$sub_class->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            @include('home.sub_class.delete')
                        </tr>
                    @endif
                @endforeach
               
            </tbody>
        </table>
    </div>
</div>
@include('home.sub_class.create')


@include('home.sub_class.script')
</x-master-layout>