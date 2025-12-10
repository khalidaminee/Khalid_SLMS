<x-master-layout>
<div class="card">
    <div class="card-header">Subjects</div>
    <div class="card-body" style="padding: 15px;">
                        <div class="row row-sm">
                            @foreach($teacher->subjects as $subject)
							<div class="col-md-4">
								<div class="box box-block bg-white">
									<div class="row">
										<div class="col-md-4 col-sm-4 text-center">
											<img class="img-fluid b-a-radius-circle" src="{{asset('SubjectImages/thumbnils/'.$subject->image)}}" alt="{{$subject->image}}">
										</div>
										<div class="col-md-8 col-sm-8">
										  <h5>{{$subject->name}}</h5>
										  <span class="btn btn-purple btn-sm">{{$subject->slug}}</span>
										  
										  	<p>
												<address>
													{{$subject->description}}<br>
													{{date('M j, Y h:ia', strtotime($subject->created_at))}}<br>
													
												</address>
										  	</p>
										  
												@if($subject->context_book != "")
													<a href="{{ url('download_context_book/'.$subject->context_book) }}">
														<i class="fa fa-download"></i> {{ $subject->context_book }}
													</a>
												@endif
											
										  <a href="{{url('teacher/lessons'.$subject->id)}}" class="btn btn-outline-primary btn-rounded btn-block">Lessons</a>
										</div>
									</div>
								</div>
							</div>
                            @endforeach
						</div>
    </div>
</div>
</x-master-layout>