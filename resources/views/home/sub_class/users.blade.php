<x-master-layout>
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addStudentToClass">
            <i class="fa fa-plus"></i> Add New Student To Class
        </button>

    </div>    
<div class="card">
        <div class="card-header">
            <div class="col-md-10">{{$sub_class->name}} Class Students</div>
            <div class="col-md-2">
                <a href="{{route('sub_classes')}}" class="btn btn-primary">Back to Classes</a>
            </div>
            
        </div>
        <div class="card-body" style="padding: 10px;" >
            <table class="table dataTable responsive" id="table-1">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Last Name</th>
                        <th>Father Name</th>
                        <th>Grand Father</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Permenent Address</th>
                        <th>Current Address</th>
                        <th>Operation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $n = 1; ?>
                    @foreach($students as $student)
                        <tr>
                            <td>{{$n}}</td>
                            <td>{{$student->name}}</td>
                            <td>{{$student->lastName}}</td>
                            <td>{{$student->father}}</td>
                            <td>{{$student->grandFather}}</td>
                            <td>{{$student->gender}}</td>
                            <td>{{$student->phone}}</td>
                            <td>
                                @if($student->village_id != null)
                                    {{$student->main_village->district->province->name}},
                                    {{$student->main_village->district->name}},
                                    {{$student->main_village->village}} 
                                @endif
                            </td>
                            <td>
                                @if($student->current_village_id != null)
                                    {{$student->current_village->district->province->name}},
                                    {{$student->current_village->district->name}},
                                    {{$student->current_village->village}}
                                @endif
                            </td>
                            <td>
                                <a href="{{url('user/show'.$student->id)}}" title="Show Record" class="btn btn-purple"><i class="fa fa-eye"></i></a>
                                <a href="{{url('user/edit'.$student->id)}}" title="Edit Record" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                                <button type="button" class="btn btn-danger" title="Delete Record" data-toggle="modal" data-target="#deleteUserFromClass{{$student->id}}" >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                            
                            @include('home.sub_class.deleteUser')
                        </tr>
                        <?php $n++; ?>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@include('home.sub_class.addUser')
@include('home.sub_class.script')
</x-master-layout>