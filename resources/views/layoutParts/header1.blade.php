<!-- Header -->
           <div class="site-header">
				<nav class="navbar navbar-light">
					<div class="navbar-left">
						<a class="navbar-brand" href="">
							<div class="logo" ><strong>SLMS</strong></div>
						</a>
						<div class="toggle-button dark sidebar-toggle-first float-xs-left hidden-md-up">
							<span class="hamburger"></span>
						</div>
						<div class="toggle-button-second dark float-xs-right hidden-md-up">
							<i class="ti-arrow-left"></i>
						</div>
						<!-- For Chatting -->
						<div class="toggle-button dark float-xs-right hidden-md-up" data-toggle="collapse" data-target="#collapse-1">
							<span class="more"></span>
						</div>
						
					</div>
					<div class="navbar-right navbar-toggleable-sm collapse" id="collapse-1">
						<div class="toggle-button light sidebar-toggle-second float-xs-left hidden-sm-down">
							<span class="hamburger"></span>
						</div>
						<div class="toggle-button-second light float-xs-right">
							<a class="text-primary"><i class="fa fa-envelope"></i></a>
						</div>
						<ul class="nav navbar-nav float-md-right">
						
							<li class="nav-item dropdown ">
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
								<a href="#" data-toggle="dropdown" aria-expanded="false">
									@if(Auth::user()->profile_photo_path != '')
										<span class="avatar box-32">
											<img src="{{asset('ProfileImages/thumbnils/'.Auth::user()->profile_photo_path)}}" alt="{{ Auth::user()->name}}" title="{{ Auth::user()->name }}">
										</span>
									@else
										{{ Auth::user()->name }}
									@endif
								</a>
								<div class="dropdown-menu dropdown-menu-right animated fadeInUp">
									
									<a class="dropdown-item" href="{{url('userProfile'.Auth::user()->id)}}">
										<i class="ti-user mr-0-5 text-primary"></i> {{\LaravelLocalization::transRoute('message.profile')}}
									</a>
									<a class="dropdown-item" href="{{route('profile.show')}}">
										<i class="ti-settings mr-0-5 text-success"></i> {{\LaravelLocalization::transRoute('message.settings')}}
									</a>
									<div class="dropdown-divider"></div>
								
											
									<!-- Authentication -->

										<a class="dropdown-item" href="{{ route('logout') }}" ><i class="ti-power-off mr-0-5 text-danger"></i> {{\LaravelLocalization::transRoute('message.sign_out')}}</a>
										
									
								</div>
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
							<form action="{{ route('posts')}}" method="get">
								<input type="text" name="searchPost"  value="{{request()->query('searchPost')}}" class="form-control b-a" placeholder="{{\LaravelLocalization::transRoute('message.search_for_posts')}}.">
								<button type="submit" class="btn bg-white b-a-0">
									<i class="ti-search"></i>
								</button>
							</form>
						</div>
					</div>
				</nav>
            </div>

