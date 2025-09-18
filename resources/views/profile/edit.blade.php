@extends('layouts.app')

@section('title', __('My Profile'))

@section('content')

<div class="row justify-content-center">
	<div class="col-md-3">
		<div class="card mb-4">
			<div class="card-header bg-white">
				{{__(' Profile Information')}}
			</div>
			<div class="card-body">                     
				@include('profile.partials.update-profile-information-form')
			</div>
		</div>
	</div>

	<div class="col-md-3">
		<div class="card mb-4">
			<div class="card-header bg-white">
				{{__(' Password Information')}}
			</div>
			<div class="card-body">                     
				@include('profile.partials.update-password-form')
			</div>
		</div>
	</div>
</div>


@endsection