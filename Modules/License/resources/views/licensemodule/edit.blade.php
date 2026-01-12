@extends('layouts.app')

@section('title', __('LicenseModule | Edit'))

@section('content')

@if(Auth::user()->role_id == 1)

<x-blade-header title="LicenseModule" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('licensemodule.update', $licensemodule->id) }}">
        @csrf
        @method('PUT')
        
    <div class="text-start">
        <div class="row">

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licensemoduleKey">{{ __('License Key') }}</label>
                <input type="text" name="license_key" value="{{ $licensemodule->license_key }}" id="licensemoduleKey" class="form-control" aria-label="licensemoduleKey" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licensemoduleName">{{ __('Module Name') }}</label>
                <input type="text" name="module_name" value="{{ $licensemodule->module_name }}" id="licensemoduleName" class="form-control" aria-label="licensemoduleName" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licensemoduleVersion">{{ __('Module Version') }}</label>
                <input type="text" name="module_version" value="{{ $licensemodule->module_version }}" id="licensemoduleVersion" class="form-control" aria-label="licensemoduleVersion" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licensemoduleDomain">{{ __('Client Domain') }}</label>
                <input type="text" name="domain" value="{{ $licensemodule->domain }}" id="licensemoduleDomain" class="form-control" aria-label="licensemoduleDomain" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licensemoduleClient">{{ __('Client Name') }}</label>
                <input type="text" name="client" value="{{ $licensemodule->client }}" id="licensemoduleClient" class="form-control" aria-label="licensemoduleClient" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licensemoduleEndDate">{{ __('License End-Date') }}</label>
                <input type="date" name="end_date" value="{{ $licensemodule->end_date }}" id="licensemoduleEndDate" class="form-control" aria-label="licensemoduleEndDate" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="licensemoduleStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="licensemoduleStatus" aria-label="licensemoduleStatus" required>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $licensemodule->status === $status1 ? 'selected' : '' }}>
                            {{ __($status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div>
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <a href="{{ route('licensemodule.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop