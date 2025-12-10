<x-master-layout>
   
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createVillage">
            <i class="fa fa-plus"></i> Create New Village
        </button>

    </div>
    
<div class="card">
    <div class="card-header">Villages</div>
    <div class="card-body" style="padding: 15px;">
        
        
        <table class="table table-striped table-bordered dataTable" id="table-1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Village</th>
                    <th>District</th>
                    <th>Province</th>
                    <th>Created Date</th>
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                @foreach($villages as $village)
                    <tr>
                        <td>{{$village->id}}</td>
                        <td>{{$village->village}}</td>
                        <td>{{$village->district->name}}</td>
                        <td>{{$village->district->province->name}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($village->created_at))}}</td>
                        <td>
                            <a href="" class="btn btn-primary" data-toggle="modal" data-target="#editVillage{{$village->id}}"><i class="fa fa-edit"></i></a>
                            <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteVillage{{$village->id}}" 
                                ><i class="fa fa-trash"></i>
                            </button>
                            
                        </td>
                       
                    </tr>
                    @include('home.village.delete')
                    @include('home.village.edit')
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Village</th>
                    <th>District</th>
                    <th>Province</th>
                    <th>Created Date</th>
                    <th>Operations</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@include('home.village.create')
@include('home.village.script')


</x-master-layout>