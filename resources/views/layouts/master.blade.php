<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \LaravelLocalization::getCurrentLocaleDirection() }}">
	
<!-- Mirrored from big-bang-studio.com/neptune/neptune-default/skins-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 17 Jan 2017 10:43:36 GMT -->
<head>
		<!-- Meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<meta name="Schools Learning Management System" content="Ministry of Education of Afghanistan.">
		<meta name="Mohammad Khalid" content="Polytechnic University - Computer Science - CIS">


		<!-- Title -->
		<title>SLMS</title>

		

		<!-- style -->
		@include('layoutParts.style2')
		<!-- Trix Editor -->
		@trixassets
		
		@livewireStyles
		
	</head>
	<body class="fixed-sidebar fixed-header content-appear skin-2">
		<div class="wrapper">

			<!-- Preloader -->
			<div class="preloader"></div>

			<!-- Sidebar -->
			<div class="site-overlay"></div>
			@include('layoutParts.sidebar1')
			

			<!-- Header -->
			@include('layoutParts.header1')

			<div class="site-content">
				<!-- Content -->
				<div class="content-area py-1">
					<div class="container-fluid">
						
                        @include('layoutParts.alertMessage')
                        {{$slot}}

						
					</div>
					@stack('modals')
					<!-- scripts -->
					@include('layoutParts.script2')

					@livewireScripts

					<!-- Footer -->
					@include('layoutParts.footer')
				</div>
				
			</div>

		</div>

        
	</body>

</html>