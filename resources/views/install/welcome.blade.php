@extends('layouts.app')

<header class="container-fluid shadow-sm sticky-top"
        style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
    <div class="container text-center py-4 text-white">
        <h1 class="fw-bold mb-0" style="font-family: Monotype Corsiva; font-size: 8rem;">Allinside</h1>
        <p class="fs-4">Project Management System</p>
    </div>
</header>

@section('content')

<div class="text-center">
	<h3>{{ __('WELCOME INSTALLATION') }}</h3>
	<a href="{{ route('install.step') }}">{{ __('START INSTALLATION') }}</a>
</div>

@endsection