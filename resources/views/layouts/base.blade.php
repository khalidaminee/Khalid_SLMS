<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \LaravelLocalization::getCurrentLocaleDirection() }}">
    <head>
        <meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<meta name="description" content="">
		<meta name="author" content="">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @include('layoutParts.style')
        @livewireStyles
        
    </head>
    <body class="fixed-sidebar fixed-header content-appear skin-2">
        <x-jet-banner />

        <div class="wrapper">
            <!-- SideBar -->
            @include('layoutParts.sidebar')
            <!-- SideBar2 -->
            @include('layoutParts.sidebar2')
            <!-- telmplate Option -->
            @include('layoutParts.templateOption')
            <!-- Page Heading -->
            @include('layoutParts.header')
            <!-- Page Content -->
            <div class="site-content">
				<!-- Content -->
				<div class="content-area py-1">
					<div class="container-fluid">
                       @include('layoutParts.alertMessage')
                       {{$slot}}

					</div>
				</div>
				@include('layoutParts.footer')
			</div>
        </div>

        @stack('modals')

        @livewireScripts
        @include('layoutParts.script')
        
    </body>
</html>
