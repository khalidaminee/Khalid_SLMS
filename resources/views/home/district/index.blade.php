<x-master-layout>
    
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createDistrict">
            <i class="fa fa-plus"></i> Create New District
        </button>

    </div>
    
<div class="card">
    <div class="card-header">Districts</div>
    <div class="card-body" style="padding: 15px;">
    <table class="table " id="table-1">
            <thead>
                
                <th>ID</th>
                <th>District</th>
                <th>Province</th>
                <th>Created Date</th>
                <th>Operations</th>

                
            </thead>
            <tbody>
                @foreach($districts as $district)
                    <tr>
                        <td>{{$district->id}}</td>
                        <td>{{$district->name}}</td>
                        <td>{{$district->province->name}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($district->created_at))}}</td>
                        <td>
                            <a href="" class="btn btn-primary" data-toggle="modal" data-target="#editDistrict{{$district->id}}"><i class="fa fa-edit"></i></a>
                            <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteDistrict{{$district->id}}" 
                                ><i class="fa fa-trash"></i>
                            </button>
                            
                        </td>
                       
                    </tr>
                    @include('home.district.delete')
                    @include('home.district.edit')
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('home.district.create')



</x-master-layout>