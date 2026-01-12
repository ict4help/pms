@extends('layouts.app')

@section('title', __('LicenseApp | Edit'))

@section('content')

@if(Auth::user()->role_id == 1)

<x-blade-header title="LicenseApp" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('licenseapp.update', $licenseapp->id) }}">
        @csrf
        @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseappKey">{{ __('License Key') }}</label>
                <input type="text" name="license_key" value="{{ $licenseapp->license_key }}" id="licenseappKey" class="form-control" aria-label="licenseappKey" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="appVersion">{{ __('App Version') }}</label>
                <input type="text" name="app_version" id="appVersion" value="{{ $licenseapp->app_version }}" class="form-control" aria-label="appVersion" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseappDomain">{{ __('Client Domain') }}</label>
                <input type="text" name="domain" value="{{ $licenseapp->domain }}" id="licenseappDomain" class="form-control" aria-label="licenseappDomain" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseappClient">{{ __('Client Name') }}</label>
                <input type="text" name="client" value="{{ $licenseapp->client }}" id="licenseappClient" class="form-control" aria-label="licenseappClient" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseappEndDate">{{ __('License End-Date') }}</label>
                <input type="date" name="end_date" value="{{ $licenseapp->end_date }}" id="licenseappEndDate" class="form-control" aria-label="licenseappEndDate" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licenseappStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="licenseappStatus" aria-label="licenseappStatus" required>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $licenseapp->status === $status1 ? 'selected' : '' }}>
                            {{ __($status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <a href="{{ route('licenseapp.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop