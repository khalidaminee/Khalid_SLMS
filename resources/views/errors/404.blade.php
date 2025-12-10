<x-guest-layout>
    <div class="bg-danger">
        <div class="error-message text-xs-center">
			<h1 class="mb-3">404<span><i class="ti-help-alt"></i></span></h1>
			<h3 class="text-uppercase">{{\LaravelLocalization::transRoute('message.404_title')}}</h3>
			<div class="error-message-text mb-3 text-2x1 ">
                <h4>
                    {{\LaravelLocalization::transRoute('message.404_message')}}
                </h4>
            </div>

			<a href="{{ url('/') }}" class="btn btn-outline-white w-min-md">
                {{\LaravelLocalization::transRoute('message.404_goHome')}}
            </a>
		</div>
    </div>
</x-guest-layout>