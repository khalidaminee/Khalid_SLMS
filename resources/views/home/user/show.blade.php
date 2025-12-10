<x-master-layout>
<div class="col-md-12">
	<div class="box box-block bg-white">
		<div class="row">
			<div class="col-md-4  text-center">
				<a href="{{ asset('ProfileImages/'.$user->profile_photo_path)}}">
                    <img class="img-fluid b-a-radius" src="{{ asset('ProfileImages/thumbnils/'.$user->profile_photo_path)}}" alt="{{$user->name}}">
                </a>
			</div>
		    <div class="col-md-8">
                <h5>{{$user->name}} {{$user->lastname}}</h5>
                <label class="btn btn-success">{{$user->utype}}</label> 
                <label class="btn btn-primary">{{$user->gender}}</label> 
                
                <h6>
                    Father Name: {{$user->father}}
                </h6>
                <h6>
                    Grand Father: {{ $user->grandFather}}
                </h6>
                @if($user->school_id != null)
                    <h6>School: {{$user->school->name}}</h6>
                
                @endif
                @if($user->class_id != null)
                    <h6>Class: {{$user->class->name}}</h6>
                
                @endif

                @if($user->village_id != null)
                   <h6>Main Address: {{$main->district->province->name}}, {{$main->district->name}}, {{$main->village}}</h6>
                   
                @endif
                @if($user->current_village_id != null)
                    <h6>Current Address: {{$current->district->province->name}}, {{$current->district->name}}, {{$current->district->name}}</h6>
                @endif
              
                <abbr title="Phone">Phone:</abbr> (+93) {{$user->phone}}
                </address>
                <p>created Date: {{date('M j, Y h:ia', strtotime($user->created_at))}}</p>
                <p></p>
                <a href="{{route('users')}}" class="btn btn-outline-primary btn-rounded">Back To Users List</a>
		    </div>
		</div>
	</div>
</div>
</x-master-layout>