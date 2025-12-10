<x-master-layout>
	<div class="card">
		<div class="card-header">{{\LaravelLocalization::transRoute('message.subjects')}}</div>
		<div class="card-body" style="padding: 15px;">
			<div class="row row-sm">
				@foreach($subjects as $subject)
				<div class="col-md-4">
					<div class="box box-block bg-white ">
						<div class="row">
							<div class="col-md-4 col-sm-4 text-center">
								<img class="img-fluid b-a-radius-circle" src="{{asset('SubjectImages/thumbnils/'.$subject->image)}}" alt="{{$subject->image}}">
							</div>
							<div class="col-md-8 col-sm-8">
								<h5>{{$subject->name}}</h5>
								<span class="btn btn-success btn-sm">{{$subject->slug}}</span>
								<p>
								<address>
									{{ substr($subject->description, 0, 35)}} {{strlen($subject->description) > 35 ? '...':''}}
								    <br>
									
									{{date('M j, Y h:ia', strtotime($subject->created_at))}}<br>
									
								</address>
								</p>
							
								<a href="{{url('student/lessons'.$subject->id)}}" class="btn btn-outline-primary btn-rounded btn-block">
									{{\LaravelLocalization::transRoute('message.lessons')}}
								</a>
							</div>
						</div>
					</div>
				</div>
				@endforeach
			</div>
		</div>
	</div>
</x-master-layout>