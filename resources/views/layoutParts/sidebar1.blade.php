<!-- Sidebar -->

<div class="site-sidebar">
	<div class="custom-scroll custom-scroll-light">
		<ul class="sidebar-menu">
			<li class="menu-title">{{\LaravelLocalization::transRoute('message.main')}}</li>
			<li>
				<a href="{{ route('posts') }}" class="waves-effect  waves-light">
					<span class="s-icon"><i class="ti-home"></i></span>
					<span class="s-text">{{\LaravelLocalization::transRoute('message.home')}}</span>
				</a>
			</li>
			<li>
				<a href="{{ url('dashboard') }}" class="waves-effect  waves-light">
					<span class="s-icon"><i class="fa fa-university"></i></span>
					<span class="s-text">{{\LaravelLocalization::transRoute('message.tutorials')}}</span>
				</a>
			</li>
			@if(Auth::user()->utype == "admin")
				@if(Auth::user()->school_id == null)
					<li>
						<a href="{{ url('tutorials') }}" class="waves-effect  waves-light">
							<span class="s-icon"><i class="fa fa-university"></i></span>
							<span class="s-text">{{\LaravelLocalization::transRoute('message.manage_tutorials')}}</span>
						</a>
					</li>
					<li>
						<a href="{{ url('quickAccess') }}" class="waves-effect  waves-light">
							<span class="s-icon"><i class="fa fa-university"></i></span>
							<span class="s-text">{{\LaravelLocalization::transRoute('message.quick_access')}}</span>
						</a>
					</li>
					<li>
						<a href="{{ url('schools') }}" class="waves-effect  waves-light">
							<span class="s-icon"><i class="fa fa-university"></i></span>
							<span class="s-text">{{\LaravelLocalization::transRoute('message.schools')}}</span>
						</a>
					</li>
				@endif
				<li class="with-sub">
					<a href="#" class="waves-effect  waves-light">
						<span class="s-caret"><i class="fa fa-angle-down"></i></span>
						<span class="tag tag-purple">2</span>
						<span class="s-icon"><i class="fa fa-suitcase"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.classes')}}</span>
					</a>
					<ul>
						<li><a href="{{route('base_classes')}}">{{\LaravelLocalization::transRoute('message.base_classes')}}</a></li>
						<li><a href="{{route('sub_classes')}}">{{\LaravelLocalization::transRoute('message.sub_classes')}}</a></li>
					</ul>
				</li>
				@if(Auth::user()->school_id == null)
					<li class="with-sub">
						<a href="#" class="waves-effect  waves-light">
							<span class="s-caret"><i class="fa fa-angle-down"></i></span>
							<span class="tag tag-purple">3</span>
							<span class="s-icon"><i class="fa fa-map-marker"></i></span>
							<span class="s-text">{{\LaravelLocalization::transRoute('message.addresses')}}</span>
						</a>
						<ul>
							<li><a href="{{route('provinces')}}">{{\LaravelLocalization::transRoute('message.provinces')}}</a></li>
							<li><a href="{{route('districts')}}">{{\LaravelLocalization::transRoute('message.districts')}}</a></li>
							<li><a href="{{route('villages')}}">{{\LaravelLocalization::transRoute('message.villages')}}</a></li>
						</ul>
					</li>
				@endif
				<li>
					<a href="{{ route('users') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-users"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.users_management')}}</span>
					</a>
				</li>
				<li>
					<a href="{{ route('subjects') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-book"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.subjects')}}</span>
					</a>
				</li>
			@endif
			@if(Auth::user()->utype == 'teacher' || Auth::user()->utype == 'admin')
				@if(Auth::user()->utype == 'teacher')
					<li>
						<a href="{{ url('teacher/subjects'.Auth::user()->id) }}" class="waves-effect  waves-light">
							<span class="s-icon"><i class="fa fa-users"></i></span>
							<span class="s-text">{{\LaravelLocalization::transRoute('message.subjects')}}</span>
						</a>
					</li>
				@endif
				<li>
					<a href="{{ route('lessons') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-leanpub"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.lessons')}}</span>
					</a>
				</li>
				<li>
					<a href="{{ route('tests') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-tasks"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.tests')}}</span>
					</a>
				</li>
				<li>
					<a href="{{ route('questions') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-question"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.questions')}}</span>
					</a>
				</li>
				<li>
					<a href="{{ route('options') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-list"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.options')}}</span>
					</a>
				</li>
				<li>
					<a href="{{ route('homeworks') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-newspaper-o"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.homeworks')}}</span>
					</a>
				</li>
			@endif
			<!-- Students Part -->
			@if(Auth::user()->utype == 'student')
				<li>
					<a href="{{ route('studentCourses') }}" class="waves-effect  waves-light">
						<span class="s-icon"><i class="fa fa-book"></i></span>
						<span class="s-text">{{\LaravelLocalization::transRoute('message.subjects')}}</span>
					</a>
				</li>
			@endif
			
		
			
		
		
		
		
	
		
		
		</ul>
	</div>
</div>