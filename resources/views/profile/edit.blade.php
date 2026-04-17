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

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="userName">{{ __('Username') }}</label>
                <input type="text" name="username" value="{{ $profile->username }}" minlength="4" maxlength="10" pattern="^\S+$" title="{{ __('One word, no space! 4-10 char!') }}" id="userName" class="form-control" aria-label="userName" placeholder="{{ __('One word, no space! 4-10 char!') }}" required>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="roleId">{{ __('Role') }}</label>
                <select class="form-select" id="roleId" disabled>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}"
                            {{ $role->id == $profile->role_id ? 'selected' : '' }}>
                            {{ $role->rolename }}
                        </option>
                    @endforeach
                </select>
                <!-- <input type="hidden" name="role_id" value="{{ $profile->role_id }}"> -->
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="teamId">{{ __('Team') }}</label>
                <select class="form-select" id="teamId" disabled>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}"
                            {{ $team->id == $profile->team_id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
                <!-- <input type="hidden" name="team_id" value="{{ $profile->team_id }}"> -->
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="profileStatus">{{ __('Status') }}</label>
                <select class="form-select" id="profileStatus" aria-label="profileStatus" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $profile->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
                <!-- <input type="hidden" name="status" value="{{ $profile->status }}"> -->
            </div>

            <div class="col-sm-3 mb-2">
                <label class="input-group mb-1" for="emailprofile">{{ __('Email') }}</label>
                <input type="text" name="email" value="{{ $profile->email }}" minlength="4" maxlength="45" pattern="^\S+$" title="{{ __('One word, no space! 4-45 char!') }}" id="emailprofile" class="form-control" aria-label="emailprofile" placeholder="{{ __('One word, no space! 4-45 char!') }}" required>
                <div class="text-secondary">{{ __('Should be a valid email to get alert notifications!') }}</div>
            </div>

            <div class="col-sm-3 mb-2">
                <label class="input-group mb-1" for="passwordprofile">{{ __('Password') }}</label>
                <input type="password" name="password" minlength="8" maxlength="20" pattern="^\S+$" title="{{ __('One word, no space! 8-20 char!') }}" id="passwordprofile" class="form-control" aria-label="passwordprofile" placeholder="{{ __('Leave blank if you do not change it...') }}">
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