<x-master-layout>
<link rel="stylesheet" href="{{ mix('css/app.css') }}">
<!-- Filter Data -->
<div class="box box-block bg-white">
	<form action="{{route('subjects')}}" method="get">
		
		<div class="row">
			<div class="col-md-12">
				<div class="col-md-4">
					<label for="filter_school">School Name: </label>
					<select name="filter_school" id="filter_school" class="form-control for-control-primary" onchange="get_BaseClass()">
						<option value="">Select School Name</option>
						@if(Auth::user()->school_id != null && Auth::user()->utype == 'admin')
							<option value="{{Auth::user()->school->id}}">{{ Auth::user()->school->name }}</option>
						@elseif(Auth::user()->school_id == null && Auth::user()->utype == 'admin')
							@foreach($schools as $school)
								<option value="{{$school->id}}">{{$school->name}}</option>
							@endforeach
						@endif

					</select>
				</div>
				<div class="col-md-4">
					<label for="baseClass">Base Class Name: </label>
					<select name="baseClass" id="baseClass" class="form-control form-control-primary" >

					</select>
				</div>
				
			</div>
		</div>
		<div class="row" style="padding: 10px;">
			<div class="col-md-12">
				<div class="col-md-8"></div>
				<div class="col-md-2">
					<a href="{{ route('subjects') }}" class="btn btn-secondary btn-block"><i class="fa fa-trash"></i> Clear Filter</a>
				</div>
				<div class="col-md-2">
					<button type="submit" class="btn btn-primary btn-block"><i class="fa fa-filter"></i> Filter</button>
				</div>
			</div>
		</div>
    </form>
</div>
<!-- Search Form -->
<div class="row">
	<div class="col-md-12">
		<div class="col-md-9"></div>
		<div class="col-md-3">
			<div class="f-form mb-1">
				<form class="form-inline" action="{{route('subjects')}}" method="GET">
					<div class="form-group l-h-1-5 m-0">
						<div class="input-group">
							<input type="search" name="search" id="search"  value="{{request()->query('search')}}"  class="form-control b-a" placeholder="Search for subjects here ...">
							<span class="input-group-btn">
								<button type="submit" class="btn bg-primary b-a">
									<i class="fa fa-search"></i> Search
								</button>
							</span>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
    <div>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#createSubject">
            <i class="fa fa-plus"></i> Create New Subject
        </button>

    </div>
    
                       <div class="row row-md">
							<div class="col-md-12">
								<div class="card" style="padding: 15px;">
									<div class="card-header text-uppercase"><b>Subjects</b></div>
                                    @forelse($subjects as $subject)
									    @if(Auth::user()->utype == "admin" && Auth::user()->school_id == null)
											<div class="posts-list posts-list-1">
												<div class="pl-item">
													<div class="media">
														<div class="media-left">
															<a href="{{asset('SubjectImages/'.$subject->image)}}">
																<div class="pli-img">
																	<img class="img-fluid" src="{{asset('SubjectImages/thumbnils/'.$subject->image)}}" >
																	<div class="tag tag-warning">{{$subject->name}}</div>
																</div>
															</a>
														</div>
														<div class="media-body">
															<div class="pli-content">
																<h5><b>{{$subject->name}}</b></h5>
																<h6>Slug: {{url($subject->slug)}}</h6>
																<p class="mb-0-5 ">{{$subject->description}}</p>
																@if($subject->base_class_id != null)
																<h6>School / Class: {{$subject->base_class->school->name}} / {{$subject->base_class->name}}</h6>
																@endif

																@if($subject->context_book != "")
																	<div class="btn btn-default py-2">
																		<a href="{{ url('download_context_book/'.$subject->context_book) }}"><i class="fa fa-download"></i> {{ $subject->context_book }}</a>
																	</div>
																@endif
																<div class="clearfix">
																	<div class="float-xs-left">
																	
																		<a class="text-purple mr-1" href="{{url('subject/teachers'.$subject->id)}}"><i class="fa fa-users"></i>Users</a>
																		<a class="text-primary mr-1" href="{{url('subject/edit'.$subject->id)}}"><i class="fa fa-edit"></i>Edit</a>
																		<a class="text-danger" href="" data-toggle="modal" data-target="#deleteSubject{{$subject->id}}"><i class="fa fa-trash"></i>Delete</a>
																	</div>
																	<div class="float-xs-right">
																		<p class="small text-uppercase text-muted">Created Date: {{date('M j, Y h:ia', strtotime($subject->created_at))}}</p>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												
												
											</div>
											@include('home.subject.delete')
										@endif
										@if(Auth::user()->utype == "admin" && Auth::user()->school_id != null && Auth::user()->school_id == $subject->base_class->school_id)
											<div class="posts-list posts-list-1">
												<div class="pl-item">
													<div class="media">
														<div class="media-left">
															<a href="#">
																<div class="pli-img">
																	<img class="img-fluid" src="{{asset('SubjectImages/thumbnils/'.$subject->image)}}" >
																	<div class="tag tag-warning">{{$subject->name}}</div>
																</div>
															</a>
														</div>
														<div class="media-body">
															<div class="pli-content">
																<h5><a class="text-black" href="">{{$subject->name}}</a></h5>
																<h6>Slug: {{$subject->slug}}</h6>
																<p class="mb-0-5">{{$subject->description}}</p>
																@if($subject->base_class_id != null)
																<h6>School / Class: {{$subject->base_class->school->name}} / {{$subject->base_class->name}}</h6>
																@endif
																@if($subject->context_book != "")
																	<div class="btn btn-default py-2">
																		<a href="{{ url('download_context_book/'.$subject->context_book) }}"><i class="fa fa-download"></i> {{ $subject->context_book }}</a>
																	</div>
																@endif
																<div class="clearfix">
																	<div class="float-xs-left">
																	
																		<a class="text-purple mr-1" href="{{url('subject/teachers'.$subject->id)}}"><i class="fa fa-users"></i>Users</a>
																		<a class="text-primary mr-1" href="{{url('subject/edit'.$subject->id)}}"><i class="fa fa-edit"></i>Edit</a>
																		<a class="text-danger" href="" data-toggle="modal" data-target="#deleteSubject{{$subject->id}}"><i class="fa fa-trash"></i>Delete</a>
																	</div>
																	<div class="float-xs-right">
																		<p class="small text-uppercase text-muted">Created Date: {{date('M j, Y h:ia', strtotime($subject->created_at))}}</p>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												
												
											</div>
											@include('home.subject.delete')
										@endif
                                    @empty
										<div class="alert-danger" style="padding: 10px;">
											Your query doesn't match to any record!
										</div>
									@endforelse
								</div>
								<div class="pagination m-0">
									<div class="page-item">
										{{ $subjects->appends(['search' => request()->query('search'), 'base_class' => request()->query('base_class')])->links()}}
									</div>
								</div>
                                
							</div>
							
						</div>




@include('home.subject.create')
@include('home.subject.script')
</x-master-layout>