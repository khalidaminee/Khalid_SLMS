    
@if(app()->getLocale() == 'en')

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap4/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/themify-icons/themify-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/font-awesome/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/animate.css/animate.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/jscrollpane/jquery.jscrollpane.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/waves/waves.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/switchery/dist/switchery.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/morris/morris.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/jvectormap/jquery-jvectormap-2.0.3.css') }}">
	<!-- sweet alert and toaster -->
	<link rel="stylesheet" href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/toastr/toastr.min.css') }}">
	<!-- light box image -->
	<link rel="stylesheet" href="{{ asset('vendor/Magnific-Popup/dist/magnific-popup.css') }}">

    <!-- Data Tables -->
    <link rel="stylesheet" href="{{ asset('vendor/DataTables/css/dataTables.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/DataTables/Responsive/css/responsive.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/DataTables/Buttons/css/buttons.dataTables.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/DataTables/Buttons/css/buttons.bootstrap4.min.css') }}">

	<!-- Loading progress bar -->
	<link rel="stylesheet" href="{{ asset('vendor/nprogress/nprogress.css') }}">
	
	<!-- Neptune CSS -->
	<link rel="stylesheet" href="{{ asset('ltr/css/core.css') }}">

@endif

@if(app()->getLocale() == 'ps' || app()->getLocale() == 'fa')

     <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap4-rtl/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/themify-icons/themify-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/font-awesome/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/animate.css/animate.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/jscrollpane/jquery.jscrollpane.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/waves/waves.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/switchery/dist/switchery.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/morris/morris.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/jvectormap/jquery-jvectormap-2.0.3.css') }}">

	<!-- light box image -->
	<link rel="stylesheet" href="{{ asset('vendor/Magnific-Popup/dist/magnific-popup.css') }}">

    <!-- Data Tables -->
    <link rel="stylesheet" href="{{ asset('vendor/DataTables/css/dataTables.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/DataTables/Responsive/css/responsive.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/DataTables/Buttons/css/buttons.dataTables.min.css') }}">
	<link rel="stylesheet" href="{{ asset('vendor/DataTables/Buttons/css/buttons.bootstrap4.min.css') }}">
	<!-- Loading progress bar -->
	<link rel="stylesheet" href="{{ asset('vendor/nprogress/nprogress.css') }}">
	<!-- Neptune CSS -->
	<link rel="stylesheet" href="{{ asset('rtl/css/core.css') }}">

@endif
<!-- CK Editor -->
<link rel="stylesheet" href="{{asset('ckeditor/contents.css')}}">
<link rel="stylesheet" href="{{asset('ckeditor/skins/moono-lisa/editor.css')}}">
<!-- JavaScript Validation -->
<link rel="stylesheet" href="{{asset('parsley/parsley.css')}}">
<!-- Video Style  -->
<link rel="stylesheet" href="{{ asset('css/video.css') }}">





