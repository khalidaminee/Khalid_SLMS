<!-- rtl -->
@if(app()->getLocale() == 'ps' || app()->getLocale() == 'fa')
<!-- Vendor CSS -->
<!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap4-rtl/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/themify-icons/themify-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/animate.css/animate.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/jscrollpane/jquery.jscrollpane.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/waves/waves.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/switchery/dist/switchery.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/morris/morris.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/jvectormap/jquery-jvectormap-2.0.3.css') }}">
	<!-- Data tables -->
	<link rel="stylesheet" href="{{asset('assets/vendor/DataTables/css/dataTables.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{asset('assets/vendor/DataTables/Responsive/css/responsive.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{asset('assets/vendor/DataTables/Buttons/css/buttons.dataTables.min.css') }}">
	<link rel="stylesheet" href="{{asset('assets/vendor/DataTables/Buttons/css/buttons.bootstrap4.min.css') }}">

	<!-- <link rel="stylesheet" href="{{asset('assets/vendor/RWD-Table-Patterns/dist/css/rwd-table.min.css') }}"> -->

	<!-- Neptune CSS -->
	<link rel="stylesheet" href="{{ asset('assets/rtl/css/core.css') }}">

@else

<!-- ltr -->

	<!-- Vendor CSS -->
	<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap4/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/themify-icons/themify-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/animate.css/animate.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/jscrollpane/jquery.jscrollpane.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/waves/waves.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/switchery/dist/switchery.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/morris/morris.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/jvectormap/jquery-jvectormap-2.0.3.css') }}">

	<!-- Data Tables -->
	<link rel="stylesheet" href="{{ asset('assets/vendor/DataTables/css/dataTables.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/DataTables/Responsive/css/responsive.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/DataTables/Buttons/css/buttons.dataTables.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/vendor/DataTables/Buttons/css/buttons.bootstrap4.min.css') }}">
     
	<!-- <link rel="stylesheet" href="{{ asset('assets/vendor/RWD-Table-Patterns/dist/css/rwd-table.min.css') }}"> -->
	<!-- Neptune CSS -->
	<link rel="stylesheet" href="{{ asset('assets/ltr/css/core.css') }}">



@endif
 <!--data table-->
 <link href="{{asset('loginAsset/assets/vendor/data-tables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">