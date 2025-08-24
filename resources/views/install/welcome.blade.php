@extends('layouts.app')

@section('content')

<div class="text-center">
	<h3>{{ __('WELCOME INSTALLATION') }}</h3>
	<a href="{{ route('install.step') }}">{{ __('START INSTALLATION') }}</a>
</div>

@endsection