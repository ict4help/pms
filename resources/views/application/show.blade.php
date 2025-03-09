@extends('layouts.app')

@section('content')

<?php use App\Models\Application;?>

@if(Application::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('Application') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Application') }} | {{ __('View') }}</b></div><br>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="name">{{ __('Application Name') }}</label>
                <input type="text" name="name" value="{{ $applications->name }}" id="name" class="form-control" aria-label="name" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="appStatus" aria-label="appStatus" disabled>>
                    <option value="{{ $applications->status }}" selected>{{ $applications->status }}</option>
                    <option value="Enabled">{{ __('Enabled') }}</option>
                    <option value="Disabled">{{ __('Disabled') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="hasChild">{{ __('Has Submenu') }}</label>
                <select class="form-select" name="haschild" id="hasChild" aria-label="hasChild" disabled>
                    <option value="{{ $applications->haschild }}" selected>{{ $applications->haschild }}</option>
                    <option value="YES">{{ __('YES') }}</option>
                    <option value="NO">{{ __('NO') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appparentId">{{ __('Parent App') }}</label>
                    <select class="form-select" name="appparent_id" id="appparentId" aria-label="appparentId" disabled>
                        @if($applications->appparent_id === 'N/A')
                        <option value="N/A" selected>N/A</option>
                        @else
                        <option value="{{ $applications->appparent_id }}" selected>{!! $applications->appParentName['name'] ?? ''!!}</option>
                        @endif
                        <option value="N/A">N/A</option>
                    @foreach($apps as $app) <option value="{{ $app->id }}">{{ $app->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appRoute">{{ __('Application Route') }}</label>
                <input type="text" name="approute" value="{{ $applications->approute }}" id="appRoute" class="form-control" aria-label="appRoute" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appTable">{{ __('Application Table') }}</label>
                <input type="text" name="apptable" value="{{ $applications->apptable }}" id="appTable" class="form-control" aria-label="appTable" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <div class="mb-2 input-group">
                    <label class="input-group mb-1" for="appIcon">{{ __('Application Icon') }}</label>
                    <input type="text" name="appicon" value="{{ $applications->appicon }}" id="appIcon" class="form-control" aria-label="appIcon" placeholder="bi bi-house" disabled><span class="input-group-text" id="basic-addon1"><a href="https://icons.getbootstrap.com/" target="_blank" class="text-dark"><i class="bi bi-link"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appPosition">{{ __('Position') }}</label>
                <input type="text" name="appposition" value="{{ $applications->appposition }}" id="appPosition" class="form-control" aria-label="appPosition" placeholder="Last position is {{$lastposition}}" disabled>
            </div>

        </div>
    </div><hr>

            <a href="{{ route('application.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop