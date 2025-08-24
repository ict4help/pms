@extends('layouts.app')

@section('content')

<h2>{{ __('INSTALLATION ALREADY COMPLETE') }}</h2>
<p>{{ __('This application has already been installed. If you need to reinstall, please delete the <code>storage/installed.lock</code> file.') }}</p>
<a href="{{ url('/') }}">{{ __('Go to home') }}</a>

@stop