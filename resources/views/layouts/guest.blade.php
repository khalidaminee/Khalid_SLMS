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
		
			<link rel="stylesheet" href="{{ asset('css/tailwind.min.css') }}">
            @include('layoutParts.style2')
			
            @livewireStyles
			<script src="{{ mix('js/app.js') }}"></script>

			
	</head>
	<body class="fixed-sidebar fixed-header content-appear skin-3">
	
		@include('guestLayoutParts.tutorialHeader')
		
		<div>
			<div class="container well ">
				{{$slot}}
			</div>
			
			@stack('modals')
			<!-- scripts -->
			@include('layoutParts.script2')
			
	
			@livewireScripts
	
			<!-- Footer -->
			@include('layoutParts.footer')

	</div>  
	</body>

</html>