<script src="{{asset('loginAsset/assets/js/scripts.js')}}"></script>

@if(app()->getLocale() == 'ps' || app()->getLocale() == 'fa')
<!-- rtl -->
    <!-- Vendor JS -->
		<script type="text/javascript" src="{{ asset('assets/vendor/jquery/jquery-1.12.3.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/tether/js/tether.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/bootstrap4-rtl/js/bootstrap.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/detectmobilebrowser/detectmobilebrowser.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/jscrollpane/jquery.mousewheel.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/jscrollpane/mwheelIntent.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/jscrollpane/jquery.jscrollpane.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/jquery-fullscreen-plugin/jquery.fullscreen-min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/waves/waves.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/switchery/dist/switchery.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/flot/jquery.flot.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/flot/jquery.flot.resize.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/CurvedLines/curvedLines.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/TinyColor/tinycolor.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/sparkline/jquery.sparkline.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/raphael/raphael.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/morris/morris.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/jvectormap/jquery-jvectormap-2.0.3.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/jvectormap/jquery-jvectormap-world-mill.js') }}"></script>
		<script type="text/javascript" src="{{ asset('assets/vendor/peity/jquery.peity.js') }}"></script>
		<!-- Data Tables -->
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/js/jquery.dataTables.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/js/dataTables.bootstrap4.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/Responsive/js/dataTables.responsive.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/Responsive/js/responsive.bootstrap4.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/Buttons/js/dataTables.buttons.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/Buttons/js/buttons.bootstrap4.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/JSZip/jszip.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/pdfmake/build/pdfmake.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/pdfmake/build/vfs_fonts.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/Buttons/js/buttons.html5.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/Buttons/js/buttons.print.min.js') }}"></script>
		<script type="text/javascript" src="{{asset('asset/vendor/DataTables/Buttons/js/buttons.colVis.min.js') }}"></script>
		
		<!-- <script type="text/javascript" src="{{asset('assets/vendor/RWD-Table-Patterns/dist/js/rwd-table.min.js') }}"></script> -->

		
		<!-- Neptune JS -->
		<script type="text/javascript" src="{{asset('assets/rtl/js/app.js') }}"></script>
		<script type="text/javascript" src="{{asset('assets/rtl/js/demo.js') }}"></script>
		<script type="text/javascript" src="{{asset('assets/rtl/js/index.js') }}"></script>
		<!-- Data Table -->
		<script type="text/javascript" src="{{asset('assets/rtl/js/tables-datatable.js') }}"></script>
		<!-- <script type="text/javascript" src="{{asset('assets/rtl/js/tables-responsive.js') }}"></script> -->





@else
<!-- ltr -->
    <!-- Vendor JS -->
    <script type="text/javascript" src="{{ asset('assets/vendor/jquery/jquery-1.12.3.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/vendor/tether/js/tether.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/vendor/bootstrap4/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/vendor/detectmobilebrowser/detectmobilebrowser.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/jscrollpane/jquery.mousewheel.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/jscrollpane/mwheelIntent.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/jscrollpane/jquery.jscrollpane.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/jquery-fullscreen-plugin/jquery.fullscreen-min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/waves/waves.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/switchery/dist/switchery.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/flot/jquery.flot.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/flot/jquery.flot.resize.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/CurvedLines/curvedLines.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/TinyColor/tinycolor.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/sparkline/jquery.sparkline.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/raphael/raphael.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/morris/morris.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/jvectormap/jquery-jvectormap-2.0.3.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/jvectormap/jquery-jvectormap-world-mill.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendor/peity/jquery.peity.js') }}"></script>

	<!-- Data Tables -->
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/js/jquery.dataTables.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/js/dataTables.bootstrap4.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/Responsive/js/dataTables.responsive.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/Responsive/js/responsive.bootstrap4.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/Buttons/js/dataTables.buttons.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/Buttons/js/buttons.bootstrap4.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/JSZip/jszip.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/pdfmake/build/pdfmake.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/pdfmake/build/vfs_fonts.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/Buttons/js/buttons.html5.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/Buttons/js/buttons.print.min.js') }}"></script>
	<script type="text/javascript" src="{{asset('assets/vendor/DataTables/Buttons/js/buttons.colVis.min.js') }}"></script>

	<!-- <script type="text/javascript" src="{{asset('assets/vendor/RWD-Table-Patterns/dist/js/rwd-table.min.js') }}"></script> -->
	<!-- Neptune JS -->
	<script type="text/javascript" src="{{ asset('assets/ltr/js/app.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/ltr/js/demo.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/ltr/js/index.js') }}"></script>
	<!-- Data Table -->
	<script type="text/javascript" src="{{asset('assets/ltr/js/tables-datatable.js') }}"></script>
	<!-- <script type="text/javascript" src="{{ asset('assets/ltr/js/tables-responsive.js') }}"></script> -->

@endif
  <!--datatables-->
  <!-- <script src="{{ asset('loginAsset/assets/vendor/data-tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('loginAsset/assets/vendor/data-tables/dataTables.bootstrap4.min.js') }}"></script> -->
    <!--init datatable-->
    <!-- <script src="{{ asset('loginAsset/assets/vendor/js-init/init-datatable.js') }}"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script> -->