<x-master-layout>
  
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createProvince">
            <i class="fa fa-plus"></i> Create New Province
        </button>

    </div>
    
<div class="card">
    <div class="card-header">Provinces</div>
    <div class="card-body" style="padding: 15px;">
    <table class="table " id="table-1">
            <thead>
                
                <th>ID</th>
                <th>Name</th>
                <th>Created Date</th>
                <th>Operations</th>

                
            </thead>
            <tbody>
                @foreach($provinces as $province)
                    <tr>
                        <td>{{$province->id}}</td>
                        <td>{{$province->name}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($province->created_at))}}</td>
                        <td>
                            <a href="{{url('province/edit'.$province->id)}}" class="btn btn-primary"
                              data-toggle="modal" data-target="#editProvince{{$province->id}}"><i class="fa fa-edit"></i></a>
                            <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteProvince{{$province->id}}" 
                                ><i class="fa fa-trash"></i>
                            </button>
                            
                        </td>
                       
                    </tr>
                    @include('home.province.delete')
                    @include('home.province.edit')
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('home.province.create')



</x-master-layout>