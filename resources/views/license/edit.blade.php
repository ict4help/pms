@extends('layouts.app')

@section('content')

<?php use App\Models\License;?>

@if(License::isAdmin())

<title>{{ __('License') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('License') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('license.update', $license->id) }}">
        @csrf
        @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseKey">{{ __('License Key') }}</label>
                <input type="text" name="license_key" value="{{ $license->license_key }}" id="licenseKey" class="form-control" aria-label="licenseKey" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appVersion">{{ __('App Version') }}</label>
                <input type="text" name="app_version" id="appVersion" value="{{ $license->app_version }}" class="form-control" aria-label="appVersion" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseDomain">{{ __('Client Domain') }}</label>
                <input type="text" name="domain" value="{{ $license->domain }}" id="licenseDomain" class="form-control" aria-label="licenseDomain" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseClient">{{ __('Client Name') }}</label>
                <input type="text" name="client" value="{{ $license->client }}" id="licenseClient" class="form-control" aria-label="licenseClient" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseEndDate">{{ __('License End-Date') }}</label>
                <input type="date" name="end_date" value="{{ $license->end_date }}" id="licenseEndDate" class="form-control" aria-label="licenseEndDate" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="licenseStatus" aria-label="licenseStatus" required>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $license->status === $status1 ? 'selected' : '' }}>
                            {{ __($status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <a href="{{ route('license.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop