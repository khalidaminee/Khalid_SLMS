<x-master-layout>
	
    <div class="card">
        <div class="card-header">
            <div class="col-md-10">{{\LaravelLocalization::transRoute('message.lesson_details') }}</div>
            <div class="col-md-2">
                <a href="{{url('student/lessons'.$lesson->subject_id)}}" class="btn btn-outline-primary btn-block">{{\LaravelLocalization::transRoute('message.lessons') }}</a>
            </div>
        </div>
        <div class="card-body" style="padding: 15px;">
                                <div class="card mb-0">
									<ul class="nav nav-tabs nav-tabs-2 profile-tabs" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#stream" role="tab">{{\LaravelLocalization::transRoute('message.lesson_details') }}</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#files" role="tab">{{\LaravelLocalization::transRoute('message.files') }}</a>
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
																<a href="{{url('student/pdfLesson'.$lesson->id)}}" class="btn btn-outline-pimrary btn-block">
																	<i class="fa fa-download"></i> DOC
																</a>
															</div>
														</div>
													</div>
													<table class="table responsive">
														<thead>
															<tr>
																<th>{{\LaravelLocalization::transRoute('message.subject_name') }}</th>
																<th>{{\LaravelLocalization::transRoute('message.title') }}</th>
																<th>{{\LaravelLocalization::transRoute('message.page') }}</th>
																<th>{{\LaravelLocalization::transRoute('message.start_date') }}</th>
																<th>{{\LaravelLocalization::transRoute('message.created_date') }}</th>
																<th>{{\LaravelLocalization::transRoute('message.image') }}</th>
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
																<th colspan="5">{{\LaravelLocalization::transRoute('message.lesson_text') }}: </th>
															</tr>
															<tr>
																<td colspan="5">{!! $lesson->full_text !!}</td>
															</tr>
															<tr>
																<th colspan="5">{{\LaravelLocalization::transRoute('message.created_by') }}: </th>
															</tr>
															<tr>
																<td colspan="5">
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
											<div class="card">
												<div class="card-body">
													<table class="table responsive">
														<thead>
															<tr>
																<th>#</th>
																<th>{{\LaravelLocalization::transRoute('message.name') }}</th>
																<th>{{\LaravelLocalization::transRoute('message.files') }}</th>
																<th>{{\LaravelLocalization::transRoute('message.download') }}</th>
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
																				<img src="{{asset('LessonFiles/thumbnils/'.$file->name)}}" alt="{{$file->name}}" width="100px;" class="responsive">
																			</a>
																		
																		@elseif($file->extension == 'pdf')
																			<img src="{{asset('icons/pdf_64px.png')}}" alt="{{$file->name}}"  width="100px;" class="responsive">
																		@elseif($file->extension == 'docx' || $file->extension == 'doc')
																			<a href="{{url('student/viewLessonFile/'.$file->id) }}">
																				<img src="{{asset('icons/word_48px.png')}}" alt="{{$file->name}}"  width="100px;" class="responsive">
																			</a>
																		@elseif($file->extension == 'xls' || $file->extension == 'xlsx' )
																			<img src="{{asset('icons/excel_48px.png')}}" alt="{{$file->name}}"  width="100px;" class="responsive">
																		@elseif($file->extension == 'avi' || $file->extension == 'mp4'|| 
																			$file->extension == 'm4v' || $file->extension =="mpg" || $ifle->extension == "mpeg" 
																			|| $file->extension == "wmv"  || $file->extension == "mov" || $file->extension == "rm" || $file->extension == "ram"
																			|| $file->extension == "swf" || $file->extension == "flv" || $file->extension == "ogg" || $file->extension == "webm")
																			<a href="{{url('student/viewLessonFile/'.$file->id) }}">
																				<img src="{{asset('icons/video_64px.png')}}" alt="{{$file->name}}"  width="100px;" class="responsive">
																			</a>
																		@elseif($file->extension == 'mp3' || $file->extension == 'mid' || $file->extension == 'midi' 
																			|| $file->extension == 'wma' || $file->extension == 'aac' || $file->extension == 'wav' )
																			<a href="{{url('student/viewLessonFile/'.$file->id) }}">
																				<img src="{{asset('icons/mp3_40px.png')}}" alt="{{$file->name}}"  width="100px;" class="responsive">
																			</a>
																		@else
																			<img src="{{asset('icons/file_48px.png')}}" alt="{{$file->name}}"  width="100px;" class="responsive">
																		@endif

																		
																	</td>
																	<td>
																		<a href="{{url('student/fileDownload'.$file->name)}}" class="btn btn-primary responsive"><i class="fa fa-download"></i> {{\LaravelLocalization::transRoute('message.download')}}</a>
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
</x-master-layout>