@extends('layouts.app')

@section('content')

<?php use App\Models\User;?>

@if(Auth::user()->role_id == 1)

<title>{{ __('User') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('User') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('user.update', $users->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="nameUser">{{ __('Name') }}</label>
                <input type="text" name="name" value="{{ $users->name }}" minlength="4" maxlength="45" title="{{ __('4-45 char!') }}" id="nameUser" class="form-control" aria-label="nameUser" placeholder="{{ __('4-45 char!') }}" required>
            </div>

            <div class="col-sm-2 mb-2">
                <label class="input-group mb-1" for="userName">{{ __('Username') }}</label>
                <input type="text" name="username" value="{{ $users->username }}" minlength="4" maxlength="10" pattern="^\S+$" title="{{ __('One word, no space! 4-10 char!') }}" id="userName" class="form-control" aria-label="userName" placeholder="{{ __('One word, no space! 4-10 char!') }}" required>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="roleId">{{ __('Role') }}</label>
                <select class="form-select" name="role_id" id="roleId" aria-label="roleId" required>
                    <option value="{{ $users->role_id }}" selected>{!! $users->userRole['rolename'] ?? ''!!}</option>
                    @foreach($roles as $role) <option value="{{ $role->id }}">{{ $role->rolename }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="teamId">{{ __('Team') }}</label>
                <select class="form-select" name="team_id" id="teamId" aria-label="teamId" required>
                    <option value="{{ $users->team_id }}" selected>{!! $users->userTeam['teamname'] ?? ''!!}</option>
                    @foreach($teams as $team) <option value="{{ $team->id }}">{{ $team->teamname }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-3 mb-2">
                <label class="input-group mb-1" for="emailUser">{{ __('Email') }}</label>
                <input type="text" name="email" value="{{ $users->email }}" minlength="4" maxlength="45" pattern="^\S+$" title="{{ __('One word, no space! 4-45 char!') }}" id="emailUser" class="form-control" aria-label="emailUser" placeholder="{{ __('One word, no space! 4-45 char!') }}" required>
            </div>

            <div class="col-sm-3 mb-2">
                <label class="input-group mb-1" for="passwordUser">{{ __('Password') }}</label>
                <input type="password" name="password" minlength="8" maxlength="20" pattern="^\S+$" title="{{ __('One word, no space! 8-20 char!') }}" id="passwordUser" class="form-control" aria-label="passwordUser" placeholder="{{ __('Leave blank if you do not change it...') }}">
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="unitStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="unitStatus" aria-label="unitStatus" required>
                    <option value="{{ $users->status }}" selected>{{ $users->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('Cancel') }}</a> -->
            <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop

@section('javascript')
<!-- This is for one element -->
<!-- <script>
  document.getElementById('userName').addEventListener('keypress', function (e) {
    if (e.key === ' ') {
      e.preventDefault();
    }
  });
</script> -->
<script>
  ['userName', 'emailUser', 'passwordUser'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>
@endsection