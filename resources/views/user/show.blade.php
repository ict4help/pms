@extends('layouts.app')

@section('content')

<?php use App\Models\User;?>

@if(Auth::user()->role_id == 1)

<title>{{ __('User') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('User') }} | {{ __('View') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="nameUser">{{ __('Name') }}</label>
                <input type="text" name="name" value="{{ $users->name }}" id="nameUser" class="form-control" aria-label="nameUser" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="userName">{{ __('Username') }}</label>
                <input type="text" name="username" value="{{ $users->username }}" id="userName" class="form-control" aria-label="userName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="roleId">{{ __('Role') }}</label>
                <select class="form-select" name="role_id" id="roleId" aria-label="roleId" disabled>
                    <option value="{{ $users->role_id }}" selected>{!! $users->userRole['rolename'] ?? ''!!}</option>
                    @foreach($roles as $role) <option value="{{ $role->id }}">{{ $role->rolename }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="teamId">{{ __('Team') }}</label>
                <select class="form-select" name="team_id" id="teamId" aria-label="teamId" disabled>
                    <option value="{{ $users->team_id }}" selected>{!! $users->userTeam['teamname'] ?? ''!!}</option>
                    @foreach($teams as $team) <option value="{{ $team->id }}">{{ $team->teamname }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="emailUser">{{ __('Email') }}</label>
                <input type="text" name="email" value="{{ $users->email }}" id="emailUser" class="form-control" aria-label="emailUser" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="passwordUser">{{ __('Password') }}</label>
                <input type="password" name="password" id="passwordUser" class="form-control" aria-label="passwordUser" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="unitStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="unitStatus" aria-label="unitStatus" disabled>
                    <option value="{{ $users->status }}" selected>{{ $users->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>

            <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop