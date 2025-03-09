@extends('layouts.app')

@section('content')

<title>{{__('MyProfile')}}</title>

<div class="container p-2 mt-2">
  <div class="row gx-5">
    <div class="card" style="width: 26rem;">
      <div class="card-header bg-white">{{__(' Profile Information')}}</div>
        <div class="card-body">                     
          @include('profile.partials.update-profile-information-form')
        </div>
      </div>&nbsp;

    <div class="card" style="width: 26rem;">
      <div class="card-header bg-white">{{__(' Password Information')}}</div>
        <div class="card-body">                     
          @include('profile.partials.update-password-form')
        </div>
      </div>&nbsp;

  </div>
</div>

@endsection