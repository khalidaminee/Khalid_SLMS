<x-master-layout>
<div class="card">
    <div class="card-header">
        <div class="col-md-10">{{$subject->name}} {{\LaravelLocalization::transRoute('message.subject_lessons')}}</div>
        <div class="col-md-2">
            <a href="{{url('studentCourses')}}" class="btn btn-secondary btn-block">{{\LaravelLocalization::transRoute('message.subjects')}}</a>
        </div>
    </div>
    <div class="card-body" style="padding: 15px;">
        <div class="row">
            <div class="col-md-12">
                <table class="table pb-4">
                    <tr>
                        <th>{{\LaravelLocalization::transRoute('message.description')}}</th>
                        <th>{{\LaravelLocalization::transRoute('message.context_book')}}</th>
                    </tr>
                    <tr>
                        <td>{{ $subject->description }}</td>
                        <td>
                            @if($subject->context_book != "")
                            <a href="{{ url('download_context_book/'.$subject->context_book) }}">
                                <i class="fa fa-download"></i> {{ $subject->context_book }}
                            </a>
                            @else
                                <p class="text-warning">Context book not added.</p>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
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
										  <span class="btn btn-success btn-sm">{{\LaravelLocalization::transRoute('message.page')}}: {{$lesson->page}}</span>
										  <span class="btn btn-success btn-sm">{{\LaravelLocalization::transRoute('message.start_date')}}: {{$lesson->start_date}}</span>
										  <p>
											<address>
                                                {{ substr($lesson->full_text, 0, 35)}} {{strlen($lesson->full_text) > 35 ? '...':''}}
                                                <br><br>
                                                @if($lesson->user_id != null)
                                                {{\LaravelLocalization::transRoute('message.created_by')}}: {{$lesson->users->name}}
                                                @endif
                                                <br>
												{{\LaravelLocalization::transRoute('message.created_date')}}: {{date('M j, Y h:ia', strtotime($lesson->created_at))}}<br>
												
											</address>
										  </p>
                                          <div class="row" style="padding: 5px;">
                                              <div class="col-md-12">
                                                  <a href="{{url('student/lessonDetails'.$lesson->id)}}" class="btn btn-outline-primary btn-rounded btn-block">{{\LaravelLocalization::transRoute('message.lesson_details')}}</a>

                                              </div>

                                          </div>
                                          <div class="row" style="padding: 5px;">
                                              <div class="col-md-12">
                                                  <div class="col-md-5">
                                                      <a href="{{url('student/lessonTests'.$lesson->id)}}" class="btn btn-primary  btn-block">
                                                      {{\LaravelLocalization::transRoute('message.tests')}} <span>({{count($lesson->tests)}})</span>
                                                      </a>

                                                  </div>
                                                  <div class="col-md-7">
                                                        <a href="{{url('student/lessonHomeworks'.$lesson->id)}}" class="btn btn-primary  btn-block">
                                                            {{\LaravelLocalization::transRoute('message.homeworks')}} <span>({{count($lesson->homework)}})</span>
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
</x-master-layout>