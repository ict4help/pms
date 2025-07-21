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

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="card-body mt-4">
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif
                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                                <div class="col-md-8">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <button type="submit" class="btn btn-sm">{{ __('Email Password Reset Link') }}</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection