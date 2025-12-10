<!-- Header -->
<div class="site-header">
	<nav class="navbar navbar-light">
		<div class="navbar-left">
			<a class="navbar-brand" href="{{ url('slms_tutorials') }}">
				<p class="2x1 text-bold">{{ \LaravelLocalization::transRoute('message.tutorials') }}</p>
			</a>
		
			<div class="toggle-button light float-xs-right hidden-md-up" data-toggle="collapse" data-target="#collapse-1">
				<span class="hamburger"></span>
			</div>
		</div>
		<div class="navbar-right navbar-toggleable-sm collapse" id="collapse-1">
			
			<ul class="nav navbar-nav float-md-right">
				
				
				
				<li class="nav-item dropdown">
					<a href="#" data-toggle="dropdown" aria-expanded="false">
						<span class="avatar box-120">
							<i class="fa fa-language"></i> {{ LaravelLocalization::getCurrentLocaleNative() }}
						</span>
					</a>
					<div class="dropdown-menu dropdown-menu-right animated fadeInUp">
						@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
								<a rel="alternate" class="dropdown-item" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
									{{ $properties['native'] }}
								</a>
						@endforeach
					</div>
				</li>
				<li class="nav-item dropdown ">
						@if(Route::has('login'))
						
							@auth
								<a href="{{ route('posts') }}">
									<i class="fa fa-home"></i> {{ \LaravelLocalization::transRoute('message.home')}}
								</a>
								
							@else
								<a href="{{ route('login') }}">
									<i class="fa fa-sign-in"></i> {{ \LaravelLocalization::transRoute('message.login_singIn') }}
								</a>
							

							@endauth
						
					@endif
					
				
				</li>
			</ul>
			<ul class="nav navbar-nav">
				<li class="nav-item hidden-sm-down">
					<a class="nav-link toggle-fullscreen" href="#">
						<i class="ti-fullscreen"></i>
					</a>
				</li>
				
			</ul>
			<div class="header-form float-md-left ml-md-2">
				@livewire('tutorial-search')
			</div>
		</div>
	</nav>
</div>