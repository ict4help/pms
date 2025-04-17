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
                <label class="input-group mb-1" for="nameUser">{{ __('Name (max. 45 char.)') }}</label>
                <input type="text" name="name" value="{{ $users->name }}" minlength="4" maxlength="45" title="{{ __('Please enter only one word!') }}" id="nameUser" class="form-control" aria-label="nameUser" required>
            </div>

            <div class="col-sm-2 mb-2">
                <label class="input-group mb-1" for="userName">{{ __('Username (max. 10 char.)') }}</label>
                <input type="text" name="username" value="{{ $users->username }}" minlength="4" maxlength="10" pattern="^\S+$" title="{{ __('Please enter only one word!') }}" id="userName" class="form-control" aria-label="userName" required>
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
                <label class="input-group mb-1" for="emailUser">{{ __('Email (max. 45 char.)') }}</label>
                <input type="text" name="email" value="{{ $users->email }}" minlength="4" maxlength="45" pattern="^\S+$" title="{{ __('Please enter only one word!') }}" id="emailUser" class="form-control" aria-label="emailUser" required>
            </div>

            <div class="col-sm-3 mb-2">
                <label class="input-group mb-1" for="passwordUser">{{ __('Password (min. 8 char.)') }}</label>
                <input type="password" name="password" minlength="8" maxlength="100" pattern="^\S+$" title="{{ __('Please enter only one word!') }}" id="passwordUser" class="form-control" aria-label="passwordUser" placeholder="Leave blank if you don't change it...">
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
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop