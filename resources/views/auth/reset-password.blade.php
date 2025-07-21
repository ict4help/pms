@extends('layouts.guest')

@section('content')

@php
use App\Models\General;
    $appname = General::value('appname');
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

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <!-- Password Reset Token -->
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <div class="card-body mt-4">
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif
                            <!-- Email Address -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="email" class="form-label">{{ __('Email Address') }}</label>             
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $request->email ?? old('email') }}" readonly required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="password" class="form-label">{{ __('Password') }}</label>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-center">
                            <button type="submit" class="btn btn-sm">{{ __('Reset Password') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection