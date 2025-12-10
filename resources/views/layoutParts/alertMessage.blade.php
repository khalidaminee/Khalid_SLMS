   
@if(app()->getLocale() == 'en')
	<style type="text/css">
		div#alert{
			z-index: 1000;
			position: absolute;
			top: 50px;
			right: 20px;
		}
		
	</style>
@endif
@if(app()->getLocale() == 'ps' || app()->getLocale() == 'fa')
	<style type="text/css">
		div#alert{
			z-index: 1000;
			position: absolute;
			top: 50px;
			left: 20px;
		}
	</style>
@endif

	

	@if(Session::has('success'))
		
		<div class="alert alert-success-fill alert-dismissible fade in" role="alert" id="alert">
			<i class="fa fa-check-square-o"></i><strong>Success: </strong> {{Session::get('success')}}
		</div>
	@endif
	
    @if(Session::has('warning'))
		<div class="alert alert-warning-fill alert-dismissible fade in" role="alert"  id="alert">
			<i class="fa fa-warning"></i><strong>Warning: </strong> {{Session::get('warning')}}
		</div>
	@endif
    @if(Session::has('error'))
		<div  class="alert alert-danger-fill alert-dismissible fade in" role="alert"  id="alert" >
		<i class="fa  fa-times-circle-o"></i><strong>Error: </strong> {{Session::get('error')}}
		</div>
	@endif


	@if(count($errors) > 0)

		<div id="alert">
			@foreach($errors->all() as $e)
				<div class="alert alert-danger-fill alert-dismissible fade in run-toast mb-0-25 waves-effect waves-light"  role="alert" >
					<i class="fa fa-times-circle"></i> <strong>Error: </strong>{{ $e }}
				</div>
				<br>
			@endforeach
		</div>
		
	@endif


	
	
<script>

	var alert = document.getElementById('alert');
	
	setTimeout(() => {
		alert.style.display = "none";
	}, 7000);
</script>