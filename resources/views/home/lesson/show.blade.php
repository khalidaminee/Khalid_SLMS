<x-master-layout>
    
	<div class="row row-md">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header text-uppercase">
					<div class="col-md-10">
						<b>Lesson Details</b>
					</div>
					<div class="col-md-2">
						<a href="{{route('lessons')}}" class="btn btn-outline-primary btn-block">Lessons</a>
					</div>
				</div>
			
				<div class="posts-list posts-list-1">
					<div class="pl-item">
						<div class="media">
							<div class="media-left">
								<a href="#">
									<div class="pli-img">
										<a href="{{asset('LessonImages/'.$lesson->image)}}">
											<img class="img-fluid" src="{{asset('LessonImages/thumbnils/'.$lesson->image)}}" >
										</a>
										
										<div class="tag tag-warning">{{$lesson->name}}</div>
									</div>
								</a>
							</div>
							<div class="media-body">
								<div class="pli-content">
									<h3>{{$lesson->title}}</h3>
									<label class="btn btn-purple btn-sm" style="border-raduis: 5px;">Page Number: {{$lesson->page}}</label>
									<div class="mb-0-5" style="padding: 5px;">
										{!! $lesson->full_text !!}
									</div>
									
									<div class="clearfix">
										<div class="float-xs-left">
											@if($lesson->subject_id != null)
												<h6>School / Class / Subject: {{$lesson->subject->base_class->school->name}} / {{$lesson->subject->base_class->name}} / {{$lesson->subject->name}}</h6>
											@endif
											<br>
											<h6>Created By: {{ $lesson->users->name }}, {{ $lesson->users->utype }}</h6>
										</div><br>
										
										<div class="float-xs-right">
											<p class="small text-uppercase text-muted">Start Date: {{date('M j, Y', strtotime($lesson->start_date))}}</p>
											<p class="small text-uppercase text-muted">Created Date: {{date('M j, Y h:ia', strtotime($lesson->created_at))}}</p>
										</div>
									</div>
									
								</div>
							</div>
						</div>
					</div>
					
					
				</div>
				
					
			</div>
			
		</div>
		
	</div>
<!-- View Lesson Tests and Homeworks -->
	<div class="card">
        <div class="card-body" style="padding: 15px;">
			<div class="card mb-0">
				<ul class="nav nav-tabs nav-tabs-2 profile-tabs" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" data-toggle="tab" href="#stream" role="tab">Tests</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#files" role="tab">Homeworks</a>
					</li>
					
				</ul>
				<div class="tab-content">
					<div class="tab-pane active" id="stream" role="tabpanel">
						<div class="card">
							<div class="card-body" style="padding: 20px;">
						
							<table class="table responsive" id="table-1">
									<thead>
									<tr>
											<th>Test ID</th>
											<th>Test Name</th>
											<th>Description</th>
											<th>Duration</th>
											<th>End Date</th>
											<th>Created Date</th>
											<!-- <th>Operations</th> -->
									</tr> 
									</thead>
									<tbody>
										
										@foreach($lesson->tests as $test)
											<tr>
												<td>{{$test->id}}</td>
												<td>{{$test->name}}</td>
												<td>{{$test->description}}</td>
												<td>{{$test->duration}} minutes</td>
												@if(date('Y/m/d', strtotime($test->end_date)) >= date('Y/m/d', strtotime(now())))
													<td class="text-primary">{{date('M j, Y', strtotime($test->end_date))}}</td>
												@else
													<td class="text-danger">{{date('M j, Y', strtotime($test->end_date))}}</td>
												@endif
												
												<td>{{date('M j, Y h:ia', strtotime($test->created_at))}}</td>
												
												<!-- <td>
													<a href="{{url('teacher/testResults'.$test->id)}}" class="btn btn-purple" title="Students"><i class="fa fa-users"></i></a>
												</td> -->
											
											</tr>
											
											
										@endforeach
									</tbody>
								</table>
								
							</div>
						</div>
					</div>
					<div class="tab-pane card-block" id="files" role="tabpanel">
						<div class="card">
							<div class="card-body">
								
							<table class="table responsive" id="table-1">
									<thead>
									<tr>
											<th>ID</th>
											<th>Title</th>
											<th>Description</th>
											<th>File</th>
											<th>End Date</th>
											<th>Lesson</th>
											<th>Created By</th>
											<th>Created Date</th>
											<!-- <th>Operations</th> -->
									</tr> 
									</thead>
									<tbody>
										@foreach($lesson->homework as $homework)
											<tr>
												<td>{{$homework->id}}</td>
												<td>{{$homework->title}}</td>
												<td>{{$homework->description}}</td>
												<td>
													<a href="{{url('teacher/downloadHomeworkFile'.$homework->file)}}">
														<div>
															@if($homework->extension == 'pdf')
																<img src="{{asset('icons/pdf_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
															@elseif($homework->extension == 'docx' || $homework->extension == 'doc')
																<img src="{{asset('icons/word_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
															@elseif($homework->extension == 'xls' || $homework->extension == 'xlsx' )
																<img src="{{asset('icons/excel_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
															@elseif($homework->extension == 'avi' || $homework->extension == 'mp4' )
																<img src="{{asset('icons/vidow_64px.png')}}" alt="{{$homework->name}}"  width="50px;">
															@elseif($homework->extension == 'mp3' || $homework->extension == 'mp4' )
																<img src="{{asset('icons/mp3_40px.png')}}" alt="{{$homework->name}}"  width="50px;">
															@else
																<img src="{{asset('icons/file_48px.png')}}" alt="{{$homework->name}}"  width="50px;">
															@endif
														</div><br>
														<i class="fa fa-download"></i> {{$homework->file}}
													</a>
												</td>
												@if(date('Y/m/d', strtotime($homework->end_date)) >= date('Y/m/d', strtotime(now())))
													<td class="text-primary">{{ date('M j, Y', strtotime($homework->end_date))}}</td>
												@else
													<td class="text-danger">{{ date('M j, Y', strtotime($homework->end_date))}}</td>
												@endif
												<td >{{$homework->lesson->title}} </td>
												<td>{{$homework->user->name}}</td>
												<td>{{date('M j, Y h:ia', strtotime($homework->created_at))}}</td>
												<!-- <td>
													<a href="{{url('teacher/homeworkResults'.$homework->id)}}" class="btn btn-purple">
														<i class="fa fa-users"></i>
													</a>
												</td> -->
												
											</tr>
											
											
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
					</div>
					
				</div>
			</div>
        </div>
    </div>


</x-master-layout>