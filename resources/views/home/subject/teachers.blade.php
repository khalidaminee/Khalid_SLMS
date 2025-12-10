<x-master-layout>
    
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addTeacher">
            <i class="fa fa-plus"></i> Add New Teacher
        </button>

    </div>
    
<div class="card">
    <div class="card-header">
        <div class="col-md-10">Teachers Of {{$subject->name}}</div>
        <div class="col-md-2">
            <a href="{{route('subjects')}}" class="btn btn-primary">
                Back to Subjects 
            </a>
        </div>
        
    </div>
    <div class="card-body" style="padding: 15px;">
    <table class="table responsive" id="table-1">
            <thead>
               <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>School Name</th>
                    <th>Phone</th>
                    <th>Created Date</th>
                    <th>Added Date</th>
                    <th>Operations</th>
               </tr> 
            </thead>
            <tbody>
                @foreach($subject->users as $teacher)
                    <tr>
                        <td>{{$teacher->id}}</td>
                        <td>{{$teacher->name}}</td>
                        <td>{{$teacher->father}}</td>
                        <td>
                            @if($teacher->school_id != null)    
                                 {{$teacher->school->name}}
                            @endif
                        </td>
                        <td>{{$teacher->phone}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($teacher->created_at))}}</td>
                        <td>
                           @foreach($teachers as $user)  
                                @if($teacher->id == $user->user_id && $user->created_at != null)
                                    {{date('M j, Y h:ia', strtotime($user->created_at))}}
                                @endif
                           @endforeach
                        </td>
                        <td>
                           
                            <a href="{{url('user/show'.$teacher->id)}}" class="btn btn-primary" title="View User Details">
                                <i class="fa fa-eye"></i>
                            </a>
                            <buutton href="" class="btn btn-danger" 
                             data-toggle="modal" data-target="#deleteTeacher{{$teacher->id}}" title="Remove From List"><i class="fa fa-trash"></i></button>
                        </td>
                       
                    </tr>
                    
                    @include('home.subject.deleteTeacher')
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('home.subject.addTeacher')
@include('home.subject.script')
</x-master-layout>