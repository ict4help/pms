@extends('layouts.guest')

@section('content')

@php
use App\Models\General;
    $showregpage = General::value('showregpage');
    $appname = General::value('appname');
    $recaptchastatus = General::value('recaptchastatus');
@endphp

<div class="container" style="font-size: 14px;">
    <div class="row mt-4">
        <div class="row justify-content-center">
            <div class="col-md-4">                 
                <div class="card shadow">
                    <a href="{{ url('/')}}" class="p-1" style="position: absolute; width: 100px;">
                        <x-application-logo/>
                    </a>
                    <div class="card-header text-white" style="background: #3F4E5E;">
                        <div style="margin-left: 90px;">
                            {{ $appname }}
                        </div>
                        <div class="float-end">
                            <a href="{{ route('login') }}" class="btn btn-sm text-white-50">{{ __('Login') }}</a>
                        </div>
                    </div>

	                <form method="POST" action="{{ route('register') }}">
	                    @csrf
	                    
		                <div class="card-body mt-4">
		                    <div class="row mb-3">
		                    	<div class="col-md-12">
			                        <label for="name" class="form-label">{{ __('Name') }}</label>
		                            <input id="name" type="text" minlength="6" maxlength="45" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('Only Letters Allowed') }}">

		                            @error('name')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                    	<div class="col-md-12">
			                        <label for="username" class="form-label">{{ __('UserName') }}</label>
		                            <input id="username" type="text" minlength="6" maxlength="10" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus pattern="^[a-z0-9]+$" oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9]/g, '')" placeholder="{{ __('One Lower Word Only') }}">

		                            @error('name')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                    	<div class="col-md-12">
			                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
		                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required autocomplete="email" placeholder="{{ __('One Lower Word Only') }}">

		                            @error('email')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                    	<div class="col-md-12">
			                        <label for="password" class="form-label">{{ __('Password') }}</label>
		                            <input id="password" type="password" minlength="6" maxlength="20" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="{{ __('No Spaces Allowed') }}">

		                            @error('password')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                    	<div class="col-md-12">
			                        <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
			                        <input id="password-confirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('No Spaces Allowed') }}">
			                    </div>
		                    </div>
		                </div>
		            	
		                <div class="card-footer text-center">
		                    <div class="row">
		                    	@if($recaptchastatus == 'Enabled')
		                    		<div name="'g-recaptcha-response" class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-action="signup"></div><hr>
		                    	@else
                        		@endif
		                        <button type="submit" class="btn btn-md">
		                            {{ __('Submit') }}
		                        </button>
		                    </div>
		                </div>
	                </form>
	            </div>
            </div>
        </div>
	</div>
</div>

@endsection

@section('javascript')

<script>
	['username', 'email', 'password', 'password-confirm'].forEach(function(id) {
		document.getElementById(id).addEventListener('keypress', function(e) {
			if (e.key === ' ') {
				e.preventDefault();
			}
		});
	});
</script>

@endsection
