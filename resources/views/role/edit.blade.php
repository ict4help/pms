@extends('layouts.app')

@section('content')

<?php use App\Models\Role;?>

@if(Auth::user()->role_id == 1)

<title>{{ __('Role') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Role') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('role.update', $roles->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-role"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-role mb-1" for="roleName">{{ __('Name') }}</label>
                <input type="text" name="rolename" value="{{ $roles->rolename }}" id="roleName" class="form-control" aria-label="roleName">
            </div>

            <div class="col-sm-12 mb-2">
                <input type="text" hidden value="{{Auth::user()->id}}" name="updated_by" id="updatedBy" class="form-control" aria-label="updatedBy">
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('role.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop