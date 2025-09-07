@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1 class="display-4">403 Forbidden</h1>
    <!-- <p class="lead">Registration is currently disabled.</p> -->
    
    <!-- <a href="{{ url()->previous() }}" class="btn btn-primary mt-3">Go Back</a> -->
    <a href="{{ url('/') }}" class="btn btn-primary mt-3">Go Back</a>
</div>
@endsection
