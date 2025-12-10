<x-master-layout>
@if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createSchool">
            <i class="fa fa-plus"></i> Create New School
        </button>

    </div>
        
    <div class="card">
        <div class="card-header">
            Schools
        </div>
        <div class="card body" style="padding: 20px;">
            <table class="table responsive dataTables_wrapper" id="table-1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>School Name</th>
                        <th>Location</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Operations</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($schools as $school)
                        <tr>
                            <td>{{$school->id}}</td>
                            <td>{{$school->name}}</td>
                            <td>{{$school->location}}</td>
                            <td>{{$school->description}}</td>
                            <td>{{date('M j, Y h:ia', strtotime($school->created_at))}}</td>
                            <td>
                                
                            
                                <button type="button" class="btn btn-primary" 
                                
                                data-toggle="modal" data-target="#editSchool{{$school->id}}"><i class="fa fa-edit"></i></button>
                                <buutton href="" class="btn btn-danger"  data-toggle="modal" data-target="#deleteSchool{{$school->id}}" ><i class="fa fa-trash"></i></button>
                            </td>
                            
                        </tr>
                        @include('home.school.delete')
                    
                        @include('home.school.edit')
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@include('home.school.create')


<script>
  
    // function edit_school($school_id){
        
    //     var method = "get";
    //     var url = "{{URL::asset('school/edit')}}"+$school_id;
    //     $.ajax({
    //         method: method,
    //         url: url,
    //         success: function(school){
    //             var school = school.school;
    //             $('#edit_school_name').val(school.name);
    //             $('#edit_school_location').val(school.location);
    //             $('#edit_school_description').val(school.description);
    //             $('edit_school_form').attr('action', {{\LaravelLocalization::localizeURL('province/update')}}+school.id);
                
                
                
    //         }
    //     });
    // }
  

    // function update_school(){
        
    //     var data = $('#edit_school_form').serialize();
    //     var action = $('#edit_school_form').attr('action');
    //     var method = $('#edit_school_form').attr('method');
    //      $.ajax({
    //         method: "post",
    //         action: action,
    //         data: data, 
    //         success: function(data){
    //             if($.isEmptyObject(data.error)){
    //                 $('#editSchool').modal('hide');
    //                 $('#edit_school_form').reset[0];
    //                 $('#table-1').ajax.reload();
    //             }
    //             else if(!$.isEmptyObject(data.error)){
                    
                    
    //                 $('#table-1').ajax.reload();
    
    //             }
    //         },
    //         error: function(){
    
    //         },
    //      })
    //  }
</script>
<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>

</x-master-layout>