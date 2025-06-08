@extends('layouts.app')

@section('content')

<title>{{__('MyProfile')}}</title>

<div class="container">
  <div class="row justify-content-center text-center">
    <div class="card ms-4 mb-4" style="width: 26rem; height: 29rem;">
      <div class="card-header bg-white">{{__(' Profile Information')}}</div>
        <div class="card-body">                     
          @include('profile.partials.update-profile-information-form')
        </div>
      </div>&nbsp;

    <div class="card ms-4" style="width: 26rem; height: 29rem;">
      <div class="card-header bg-white">{{__(' Password Information')}}</div>
        <div class="card-body">                     
          @include('profile.partials.update-password-form')
        </div>
      </div>

  </div>
</div>

@endsection