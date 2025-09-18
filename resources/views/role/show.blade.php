@extends('layouts.app')

@section('title', __('Role | View'))

@section('content')

@if(Auth::user()->role_id == 1)

<x-blade-header title="Role" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-role"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-role mb-1" for="roleName">{{ __('Name') }}</label>
                <input type="text" name="rolename" value="{{ $roles->rolename }}" id="roleName" class="form-control" aria-label="roleName" disabled>
            </div>

        </div>
    </div>
            <a href="{{ route('role.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop