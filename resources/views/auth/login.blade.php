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
                            @if($showregpage == 'YES')
                            <a href="{{ route('register') }}" class="btn btn-sm text-white-50">{{ __('Register') }}</a>
                            @else
                                <div class="text-sm text-white-50">Readme<i class="bi bi-exclamation-circle ms-2 text-sm text-gray-600 dark:text-gray-400" data-bs-toggle="popover" data-bs-placement="top" data-bs-html="true" data-bs-title="{{ __('Important') }}" data-bs-content="{{ __('The Register feature is not available. Please LOGIN as Superadmin and allow the button visibility and functionality!') }}"></i></div>           
                            @endif
                        </div>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                    <div class="card-body mt-4">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="password" class="form-label">{{ __(' Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        @if($recaptchastatus == 'Enabled')
                            <div name="'g-recaptcha-response" class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-action="login"></div><hr>
                        @else
                        @endif
                        <div class="d-inline">
                            <button type="submit" class="btn btn-md">{{ __('Login') }}</button>
                            @if (Route::has('password.request'))
                                <a class="btn btn-md float-end text-secondary" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                            @endif
                        </div><hr>
                        <div class="d-inline">
                            <a href="https://buymeacoffee.com/allinside/e/349272" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 30px !important;width: 150px !important;" ></a>
                            <a href="https://www.patreon.com/posts/project-system-131584495?source=storefront" class="float-end" target="_blank"><x-patreon-logo/></a>
                        </div>              
                    </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection