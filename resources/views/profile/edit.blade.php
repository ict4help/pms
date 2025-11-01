@extends('layouts.app')

@section('title', __('Profile | Edit'))

@section('content')

<x-blade-header title="Profile" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="nameprofile">{{ __('Name') }}</label>
                <input type="text" name="name" value="{{ $profile->name }}" minlength="4" maxlength="45" title="{{ __('4-45 char!') }}" id="nameprofile" class="form-control" aria-label="nameprofile" placeholder="{{ __('4-45 char!') }}" required>
            </div>

            <div class="col-sm-2 mb-2">
                <label class="input-group mb-1" for="userName">{{ __('Username') }}</label>
                <input type="text" name="username" value="{{ $profile->username }}" minlength="4" maxlength="10" pattern="^\S+$" title="{{ __('One word, no space! 4-10 char!') }}" id="userName" class="form-control" aria-label="userName" placeholder="{{ __('One word, no space! 4-10 char!') }}" required>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="roleId">{{ __('Role') }}</label>
                <select class="form-select" name="role_id" id="roleId" aria-label="roleId" disabled>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}"
                            @if($role->id == $profile->role_id) selected @endif>
                            {{ $role->rolename }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="teamId">{{ __('Team') }}</label>
                <select class="form-select" name="team_id" id="teamId" aria-label="teamId" disabled>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}"
                            @if($team->id == $profile->team_id) selected @endif>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-3 mb-2">
                <label class="input-group mb-1" for="emailprofile">{{ __('Email') }}</label>
                <input type="text" name="email" value="{{ $profile->email }}" minlength="4" maxlength="45" pattern="^\S+$" title="{{ __('One word, no space! 4-45 char!') }}" id="emailprofile" class="form-control" aria-label="emailprofile" placeholder="{{ __('One word, no space! 4-45 char!') }}" required>
            </div>

            <div class="col-sm-3 mb-2">
                <label class="input-group mb-1" for="passwordprofile">{{ __('Password') }}</label>
                <input type="password" name="password" minlength="8" maxlength="20" pattern="^\S+$" title="{{ __('One word, no space! 8-20 char!') }}" id="passwordprofile" class="form-control" aria-label="passwordprofile" placeholder="{{ __('Leave blank if you do not change it...') }}">
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="profileStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="profileStatus" aria-label="profileStatus" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $profile->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('Cancel') }}</a> -->
            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-danger">{{ __('Cancel') }}</a>

    </form>

</div>
@stop

@section('javascript')
<!-- This is for one element -->
<!-- <script>
  document.getElementById('profileName').addEventListener('keypress', function (e) {
    if (e.key === ' ') {
      e.preventDefault();
    }
  });
</script> -->
<script>
  ['profileName', 'emailprofile', 'passwordprofile'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>
@endsection