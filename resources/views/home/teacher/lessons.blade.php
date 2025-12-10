<x-master-layout>
<div>
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createLesson">
        <i class="fa fa-plus"></i> Create New Lesson
    </button>

</div>
<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$subject->name}} Subject Lessons </div>
        <div class="col-md-2">
            <a href="{{url('teacher/subjects'.Auth::user()->id)}}" class="btn btn-secondary btn-block">Subjects</a>
        </div>
    </div>
    <div class="card-body" style="padding: 15px;">
                        <div class="row row-sm">
                            @foreach($lessons as $lesson)
							<div class="col-md-4">
								<div class="box box-block bg-white">
									<div class="row">
										<div class="col-md-4 col-sm-4 text-center">
											<img class="img-fluid b-a-radius" src="{{asset('LessonImages/thumbnils/'.$lesson->image)}}" alt="{{$lesson->image}}">
										</div>
										<div class="col-md-8 col-sm-8">
										  <h5>{{$lesson->title}}</h5>
										  <span class="btn btn-purple btn-sm">Page: {{$lesson->page}}</span>
										  <span class="btn btn-purple btn-sm">Start Date: {{date('M j, Y', strtotime($lesson->start_date))}}</span>
										  <p>
											<address>
                                                {{ substr($lesson->full_text, 0, 35)}} {{strlen($lesson->full_text) > 35 ? '...':''}}<br>
                                                <br>
                                                @if($lesson->user_id != null)
												    Created By: {{$lesson->users->name}}
                                                @endif
                                                <br>
												Created Date: {{date('M j, Y h:ia', strtotime($lesson->created_at))}}<br>
												
											</address>
										  </p>
                                          <div class="row" style="padding: 5px;">
                                              <div class="col-md-12">
                                                  <a href="{{url('teacher/lessonDetails'.$lesson->id)}}" class="btn btn-outline-primary btn-rounded btn-block">Lesson Details</a>

                                              </div>

                                          </div>
                                          <div class="row" style="padding: 5px;">
                                              <div class="col-md-12">
                                                  <div class="col-md-5">
                                                    <a href="{{url('teacher/lessonTests'.$lesson->id)}}" class="btn btn-primary  btn-block">
                                                        Tests <span>({{count($lesson->tests)}})</span>
                                                    </a>

                                                  </div>
                                                  <div class="col-md-7">
                                                        <a href="{{url('teacher/lessonHomeworks'.$lesson->id)}}" class="btn btn-primary  btn-block">
                                                            Homeworks <span>({{count($lesson->homework)}})</span>
                                                        </a>

                                                  </div>
                                              </div>

                                          </div>
										</div>
									</div>
								</div>
							</div>
                            @endforeach
						</div>
    </div>
</div>

@include('home.teacher.createLesson')
</x-master-layout>