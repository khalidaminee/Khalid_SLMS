<x-master-layout>
    
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createBaseClass">
            <i class="fa fa-plus"></i> Create New Base Class
        </button>

    </div>
    
<div class="card">
    <div class="card-header">All Base Classes</div>
    <div class="card-body" style="padding: 15px;">
    <table class="table " id="table-1">
            <thead>
                
                <th>ID</th>
                <th>Base Class Name</th>
                <th>Description</th>
                <th>School Name</th>
                <th>Created Date</th>
                <th>Operations</th>

                
            </thead>
            <tbody>
                @foreach($base_classes as $base_class)
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
                        <tr>
                            <td>{{$base_class->id}}</td>
                            <td>{{$base_class->name}}</td>
                            <td>{{$base_class->description}}</td>
                            <td>{{$base_class->school->name}}</td>
                            <td>{{date('M j, Y h:ia', strtotime($base_class->created_at))}}</td>
                            <td>
                                <a href="{{url('base_class/books'.$base_class->id)}}" class="btn btn-purple" ><i class="fa fa-book"></i></a>
                                <a href="{{url('base_class/edit'.$base_class->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteBaseClass{{$base_class->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            @include('home.base_class.delete')
                        </tr>
                    @endif
                    @if(Auth::user()->utype == "admin" && Auth::user()->school_id != null && Auth::user()->school_id == $base_class->school_id)
                        <tr>
                            <td>{{$base_class->id}}</td>
                            <td>{{$base_class->name}}</td>
                            <td>{{$base_class->description}}</td>
                            <td>{{$base_class->school->name}}</td>
                            <td>{{date('M j, Y h:ia', strtotime($base_class->created_at))}}</td>
                            <td>
                                <a href="{{url('base_class/books'.$base_class->id)}}" class="btn btn-purple" ><i class="fa fa-book"></i></a>
                                <a href="{{url('base_class/edit'.$base_class->id)}}" class="btn btn-primary" ><i class="fa fa-edit"></i></a>
                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteBaseClass{{$base_class->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            @include('home.base_class.delete')
                        </tr>
                    @endif
                    
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('home.base_class.create')




</x-master-layout>