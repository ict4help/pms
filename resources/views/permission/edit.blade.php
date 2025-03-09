@extends('layouts.app')

@section('content')

<?php use App\Models\Permission;?>

@if(Permission::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('Permission') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Permission') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('permission.updatePermission') }}">
    @csrf

        <div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="p-3">
        <table class="display table table-striped table-bordered table-hover table-condensed table-responsive text-start" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('User') }}</th>
                    <th>{{ __('Application') }}</th>
                    <th>{{ __('Write') }}</th>
                    <th>{{ __('Read') }}</th>
                </tr>
            </thead>
            
            <tbody>
                <tr>
                    <td>
                        <select class="form-select" name="user_id" id="userId" aria-label="userId">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach ($users as $user)<option value="{{ $user->id }}" required>{{ $user->name }}</option>@endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-select" name="app_id[]" id="appId" aria-label="appId" multiple="true" size="20">
                            <option value="" disabled selected>{{ __('Select...') }}</option>
                            @foreach ($apps as $app)<option value="{{ $app->id }}" required>{{ $app->name }}</option>@endforeach
                        </select>
                    </td>
                    <td>
                        <input type="checkbox" name="app_write" id="appWrite" class="form-check-input" aria-label="appWrite">
                    </td>
                    <td>
                        <input type="checkbox" name="app_read" id="appRead" class="form-check-input" aria-label="appRead">
                    </td>
                </tr>  
            </tbody>
        </table>
    </div>
    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('permission.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop