<x-master-layout>
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">Lesson Details</div>
            <div class="col-md-2">
                <a href="{{url('teacher/lessons'.$lesson->subject_id)}}" class="btn btn-outline-primary btn-block">Back To Lesson</a>
            </div>
        </div>
        <div class="card-body" style="padding: 15px;">
			<div class="card mb-0">
				<ul class="nav nav-tabs nav-tabs-2 profile-tabs" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" data-toggle="tab" href="#stream" role="tab">Lesson Details</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#files" role="tab">Files</a>
					</li>
					
				</ul>
				<div class="tab-content">
					<div class="tab-pane active" id="stream" role="tabpanel">
						<div class="card">
							<div class="card-body" style="padding: 20px;">
							<div class="row">
								<div class="col-md-12">
									<div class="col-md-10"></div>
									<div class="col-md-2">
										<a href="" class="btn btn-outline-pimrary btn-block"><i class="fa fa-print"></i> DOC</a>
									</div>
								</div>
							</div>
								<table class="table responsive">
									<thead>
										<tr>
											<th>Subject Name</th>
											<th>Lesson Title</th>
											<th>Lesson Page</th>
											<th>Start Date</th>
											<th>Created Date</th>
											<th>Lesson Image</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>
												@if($lesson->subject_id != null)
													{{$lesson->subject->name}}
												@endif
											</td>
											<td>{{$lesson->title}}</td>
											<td>{{$lesson->page}}</td>
											
											<td>{{date('M j, Y h:ia', strtotime($lesson->start_date))}}</td>
											<td>{{date('M j, Y h:ia', strtotime($lesson->created_at))}}</td>
											<td>
												<a href="{{asset('LessonImages/'.$lesson->image)}}">
													<img src="{{asset('LessonImages/thumbnils/'.$lesson->image)}}" alt="{{$lesson->image}}">
											    </a>
											</td>

											
										</tr>
										<tr>
											<th>Lesson Text: </th>
										</tr>
										<tr>
											<td>{!! $lesson->full_text !!}</td>
										</tr>
										<tr>
											<th>Created By: </th>
										</tr>
										<tr>
											<td>
												@if($lesson->user_id != null)
													{{$lesson->users->name}}
												@endif
											</td>
										</tr>
									</tbody>
								</table>
								
							</div>
						</div>
					</div>
					<div class="tab-pane card-block" id="files" role="tabpanel">
						<div class="row">
							
							
							<div class="col-md-10">
								<a  class="btn btn-success" data-toggle="modal" data-target="#addLessonFiles"><i class="fa fa-plus"></i></a>
							</div>
							
						</div>
						<div class="card">
							<div class="card-body">
								
								<table class="table responsive">
									<thead>
										<tr>
											<th>#</th>
											<th>Name</th>
											<th>File</th>
											<th>Download</th>
										</tr>
									</thead>
									<tbody>
										<?php $n = 1; ?>
										@foreach($files as $file)
											<tr>
												<td>{{$n}}</td>
												<td>{{$file->name}}</td>
												<td>
													@if($file->extension == 'jpg' || $file->extension == 'jpeg' || $file->extension == 'png' || $file->extension == 'gif' ||$file->extension == 'svg' )
														<a href="{{asset('LessonFiles/'.$file->name)}}">
															<img src="{{asset('LessonFiles/thumbnils/'.$file->name)}}" alt="{{$file->name}}" width="100px;">
														</a>
													
													@elseif($file->extension == 'pdf')
														<img src="{{asset('icons/pdf_64px.png')}}" alt="{{$file->name}}"  width="100px;">
													@elseif($file->extension == 'docx' || $file->extension == 'doc')
													<img src="{{asset('icons/word_48px.png')}}" alt="{{$file->name}}"  width="100px;">
													@elseif($file->extension == 'xls' || $file->extension == 'xlsx' )
													<img src="{{asset('icons/excel_48px.png')}}" alt="{{$file->name}}"  width="100px;">
													@elseif($file->extension == 'avi' || $file->extension == 'mp4' )
													<img src="{{asset('icons/vidow_64px.png')}}" alt="{{$file->name}}"  width="100px;">
													@elseif($file->extension == 'mp3' || $file->extension == 'mp4' )
													<img src="{{asset('icons/mp3_40px.png')}}" alt="{{$file->name}}"  width="100px;">
													@else
													<img src="{{asset('icons/file_48px.png')}}" alt="{{$file->name}}"  width="100px;">
													@endif
												</td>
												<td>
													<a href="{{url('student/fileDownload'.$file->name)}}" class="btn btn-primary"><i class="fa fa-download"></i> Download</a>
												</td>
											</tr>
											<?php $n++; ?>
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
	@include('home.teacher.addLessonFiles')
</x-master-layout>