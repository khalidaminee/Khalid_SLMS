<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \LaravelLocalization::getCurrentLocaleDirection() }}">
	
<!-- Mirrored from big-bang-studio.com/neptune/neptune-material/pages-sign-in.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 17 Jan 2017 10:59:56 GMT -->
<head>
		<!-- Meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<meta name="Schools Learning Management System" content="Ministry of Education of Afghanistan.">
		<meta name="Mohammad Khalid" content="Polytechnic University - Computer Science - CIS">

		<!-- Title -->
		<title>SLMS</title>

		<link rel="stylesheet" href="{{ asset('css/app.css')}}">
	
        @if(app()->getLocale() == 'ps' || app()->getLocale() == 'fa')
        <!-- Vendor CSS -->
		<link rel="stylesheet" href="{{asset('assets/vendor/bootstrap4/css/bootstrap.min.css') }}">
		<link rel="stylesheet" href="{{asset('assets/vendor/themify-icons/themify-icons.css') }}">
		<link rel="stylesheet" href="{{asset('assets/vendor/font-awesome/css/font-awesome.min.css') }}">

		<!-- Neptune CSS -->
		<link rel="stylesheet" href="{{asset('assets/rtl/css/core.css') }}">
        @else
        <!-- Vendor CSS -->
        <link rel="stylesheet" href="{{asset('assets/vendor/bootstrap4/css/bootstrap.min.css') }}">
		<link rel="stylesheet" href="{{asset('assets/vendor/themify-icons/themify-icons.css') }}">
		<link rel="stylesheet" href="{{asset('assets/vendor/font-awesome/css/font-awesome.min.css') }}">

		<!-- Neptune CSS -->
		<link rel="stylesheet" href="{{asset('assets/ltr/css/core.css') }}">

        @endif
  
			<!-- JavaScript Validation -->
		<link rel="stylesheet" href="{{asset('parsley/parsley.css')}}">

	</head>
	<body class="material-design img-cover ">
		<!-- style="background-image: url(img/photos-1/2.jpg);" -->
		<div class="container-fluid">
			@include('layoutParts.alertMessage')
			<div class="sign-form py-3">
				<div class="row">
					<div class="col-md-6 offset-md-3 px-3" style="padding: 5px;">
                    <x-jet-validation-errors class="mb-4 text-danger" />
						<div class="box b-a-0 px-3 py-3">
							<div class="p-2 text-xs-center">
								<h5 class="text-purple">
									{{ \LaravelLocalization::transRoute('message.login_welcome')}}
									
								</h5>
							</div>
							<!-- Login Form -->
							@if(App\Models\User::count('id') != 0)
								
								<form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('login')}}" method="POST">
									@csrf
									<div class="form-group">
										<div class="input-group ">
											<div class="input-group-addon text-purple"><i class="ti-email"></i></div>
											<input type="email" name="email" id="email"class="form-control" id="exampleInputEmail" autofocus placeholder="{{ \LaravelLocalization::transRoute('message.email')}}">
											
										</div>
									</div>
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon text-purple"><i class="ti-key"></i></div>
											<input type="password" name="password" id="password"class="form-control" id="exampleInputPassword" placeholder="{{ \LaravelLocalization::transRoute('message.password')}}">
										</div>
									</div>
									
									<div class="form-group mb-0">
										<button type="submit" class="btn btn-purple  text-uppercase label-right mb-0-25">
										<span class="btn-label"><i class="fa fa-sign-in"></i></span>
										{{ \LaravelLocalization::transRoute('message.login_singIn')}}

										</button>
									</div>
								</form>
							@endif
							<!-- User Registration Part if none exist in the database -->
							@if(App\Models\User::count('id')  == 0)
								<form class="form-material mb-1" data-parsley-validate
								action="{{\LaravelLocalization::localizeURL('userRegister')}}" method="POST">
									@csrf
									<div class="form-group">
										<div class="input-group ">
											<div class="input-group-addon text-purple"><i class="ti-user"></i></div>
											<input type="text" name="userName" id="userName"class="form-control"  autofocus data-parsley-required
											placeholder="{{ \LaravelLocalization::transRoute('message.name')}}">
											
										</div>
									</div>
									<div class="form-group">
										<div class="input-group ">
											<div class="input-group-addon text-purple"><i class="ti-user"></i></div>
											<input type="text" name="fatherName" id="fatherName"class="form-control"  autofocus data-parsley-required
											placeholder="{{ \LaravelLocalization::transRoute('message.father_name')}}">
											
										</div>
									</div>
									<div class="form-group">
										<div class="input-group ">
										<div class="input-group-addon text-purple"><i class="fa fa-male"></i>/<i class="fa fa-female"></i></div>
									<div class="radio-group" data-parsley-required>
										<label class="form-check-inline">
											<input class="form-check-input " type="radio" name="gender" id="male" value="Male" data-parsley-required> 
											<span class="px-2">
												{{ \LaravelLocalization::transRoute('message.male')}}
											</span>
										</label>
										<label class="form-check-inline">
											<input class="form-check-input  " type="radio" name="gender" id="female" value="Female" data-parsley-required confirm> 
											<span class="px-2">
												{{ \LaravelLocalization::transRoute('message.female')}}

											</span>
										</label>
										<label class="form-check-inline">
											<input class="form-check-input " type="radio" name="gender" id="other" value="Other" data-parsley-required confirm> 
											<span class="px-2">
												{{ \LaravelLocalization::transRoute('message.other')}}
											</span>
										</label>
									</div>
											
										</div>
									</div>
									<div class="form-group">
										<div class="input-group ">
											<div class="input-group-addon text-purple"><i class="ti-email"></i></div>
											<input type="email" name="email" id="email"class="form-control" 
											id="exampleInputEmail" autofocus data-parsley-required
											placeholder="{{ \LaravelLocalization::transRoute('message.email')}}">
											
										</div>
									</div>
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon text-purple"><i class="ti-key"></i></div>
											<input type="password" name="password" id="password"class="form-control" 
											id="exampleInputPassword" data-parsley-required
											placeholder="{{ \LaravelLocalization::transRoute('message.password')}}">
										</div>
									</div>
									<div class="form-group">
										<div class="input-group">
										<div class="input-group-addon text-primary"><i class="ti-key"></i></div>
											<input type="password" name="password_confirmation" id="password_confirmation" 
											class="form-control" data-parsley-required 
											placeholder="{{ \LaravelLocalization::transRoute('message.confirm_password')}}">
										</div>
									</div>
									<div class="form-group">
										<div class="input-group">
										<div class="input-group-addon text-purple"><i class="ti-user"></i></div>
											<select name="utype" id="utype">
												<option value="admin" selected>
													Admin
												</option>
											</select>
										</div>
									</div>
									
									<div class="form-group mb-0">
										<button type="submit" class="btn btn-purple  text-uppercase label-right mb-0-25">
										<span class="btn-label"><i class="fa fa-sign-in"></i></span>
										{{ \LaravelLocalization::transRoute('message.login_singIn')}}

										</button>
									</div>
								</form>
							@endif
							<div class="text-xs text-muted">

							</div>
							
							<hr class="bg-primary">
							<div class="px-2">
								<div class="clearfix">
									<div class="dropdown dropdown float-xs-right mr-0-25">
									
										<button class="btn btn-outline-secondary text-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											<i class="fa fa-language"> </i> {{ LaravelLocalization::getCurrentLocaleNative() }}
										</button>
										<a class="btn btn-outline-secondary text-primary" href="{{ url('/') }}" >
											<i class="fa fa-book"> </i> {{ \LaravelLocalization::transRoute('message.slms_tutorial') }}
										</a>

										<div class="dropdown-menu animated flipInY" aria-labelledby="dropdownMenuButton">
											@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
											
												<a rel="alternate" class="dropdown-item" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
													{{ $properties['native'] }}
												</a>
											@endforeach
											
										</div>
									</div>
									
									
								</div>

						
							</div>
							
						
							
						</div>
					</div>
				</div>
			</div>
		</div>

        @if(app()->getLocale() == 'ps' || app()->getLocale() == 'fa')

		<!-- Vendor JS -->
		<script type="text/javascript" src="{{ asset('assets/vendor/jquery/jquery-1.12.3.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/tether/js/tether.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/bootstrap4/js/bootstrap.min.js') }}"></script>
        @endif
		@if(app()->getLocale() == 'en')
		<!-- Vendor JS -->
		<script type="text/javascript" src="{{ asset('assets/vendor/jquery/jquery-1.12.3.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/tether/js/tether.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/bootstrap4/js/bootstrap.min.js') }}"></script>

        @endif
		<!-- JavaScript Validation -->
		<script src="{{asset('parsley/parsley.min.js')}}"></script>	


	</body>

</html>