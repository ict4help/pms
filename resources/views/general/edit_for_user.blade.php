@extends('layouts.app')

@section('content')

<?php use App\Models\General;?>

@if(General::isUser())

<title>{{ __('general.General') }}</title>

<div class="container-fluid shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('GENERAL') }} | {{ __('Edit') }}</b></div><hr>

<form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $generals->id) }}">
@csrf
@method('PUT')

<div class="row p-3">
    <div class="col-sm-12 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="appName">{{ __('Application Name') }}</label>
                    <input type="text" name="appname" value="{{ $generals->appname }}" id="appName" class="form-control" aria-label="appName" readonly="true">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="licenseCode">{{ __('License Code') }}</label>
                    <input type="text" name="license" value="{{ $generals->license }}" id="licenseCode" class="form-control" aria-label="licenseCode" readonly="true">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="imgHeight">{{ __('Logo Height (px)') }}</label>
                    <input type="text" name="imgheight" value="{{ $generals->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight" readonly="true">
                </div>
            </div>
        </div>
    </div>        

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="imgWidth">{{ __('Logo Width (px)') }}</label>
                    <input type="text" name="imgwidth" value="{{ $generals->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth" readonly="true">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="showRegPage">{{ __('Show Registration Page') }}</label>
                    <select class="form-select" name="showregpage" id="showRegPage" aria-label="showRegPage" onmousedown="return false;">
                        @php
                            $showregpage2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showregpage2 as $showregpage1)
                            <option value="{{ $showregpage1 }}" {{ $generals->showregpage === $showregpage1 ? 'selected' : '' }}>
                                {{ __($showregpage1) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="sitePath">{{ __('Site Path') }}</label>
                    <input type="text" name="sitepath" value="{{ $generals->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath" readonly="true">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="showDoc">{{ __('Show Documentation') }}</label>
                    <select class="form-select" name="showdoc" id="showDoc" aria-label="showDoc" readonly>
                        @php
                            $showdoc2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showdoc2 as $showdoc1)
                            <option value="{{ $showdoc1 }}" {{ $generals->showdoc === $showdoc1 ? 'selected' : '' }}>
                                {{ __($showdoc1) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="showDescr">{{ __('Show Description') }}</label>
                    <select class="form-select" name="showdescr" id="showDescr" aria-label="showDescr" readonly>
                        @php
                            $showdescr2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showdescr2 as $showdescr1)
                            <option value="{{ $showdescr1 }}" {{ $generals->showdescr === $showdescr1 ? 'selected' : '' }}>
                                {{ __($showdescr1) }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-12 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="input-group">
                        <label class="input-group-text text-success" for="cronSecretKey">{{ __('Cron Job Status') }}</label>
                        <select class="form-select" name="cron_job_status" id="cronSecretKey" aria-label="cronSecretKey" onmousedown="return false;">
                            @php
                                $status1 = ['Enabled', 'Disabled'];
                            @endphp
                            @foreach ($status1 as $status)
                                <option value="{{ $status }}" {{ $generals->cron_job_status === $status ? 'selected' : '' }}>
                                    {{ __($status) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                    <span class="input-group-text" id="generate-key">Generate Random Key &nbsp;<!--  <i class="bi bi-plus-lg"> --></i><input type="text" name="cron_secret_key" value="{{ __('Hidden for User') }}" maxlength="45" id="cronSecretKey" class="form-control" aria-label="cronSecretKey" readonly></span>
                </div>
            </div>
        </div>
    </div>

    <!-- {{ __('general.Google_Analytic') }} -->
    <div class="col-sm-12 col-md-6 mb-4">
        <div class="card text-start p-2">
        <div class="input-group">
        <label class="input-group-text text-success" for="googleAnalyticStatus">{{ __('Google Analytic Status') }}</label>
        <select class="form-select" name="googleanalyticstatus" id="googleAnalyticStatus" aria-label="googleAnalyticStatus" onmousedown="return false;">
            @php
                $status1 = ['Enabled', 'Disabled'];
            @endphp
            @foreach ($status1 as $status)
                <option value="{{ $status }}" {{ $generals->googleanalyticstatus === $status ? 'selected' : '' }}>
                    {{ __($status) }}
                </option>
            @endforeach            
        </select>
        </div>
        <label class="input-group-text text-success" for="googleAnalytic">{{ __('Google Analytic Code') }}</label>
        @if($generals->googleanalyticstatus == 'Enabled')
        <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('<!-- Google tag (gtag.js) --><script async src=https://www.googletagmanager.com/gtag/js?id=your_ID_here></script>...') }}" aria-label="googleAnalytic">{{ __('Hidden for User') }}</textarea>
        </div>
        @else
        <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('<!-- Google tag (gtag.js) --><script async src=https://www.googletagmanager.com/gtag/js?id=your_ID_here></script>...') }}" aria-label="googleAnalytic" readonly="true">{{ $generals->googleanalytic }}</textarea>
        </div>
        @endif
    </div>

    <!-- {{ __('general.Menu Show Stylesheet') }} -->
    <div class="col-sm-12 col-md-6 mb-4">
        <div class="card text-start p-2">
        <div class="input-group">
        <label class="input-group-text text-success" for="menuStylesheetShowStatus">{{ __('Show Sidebar Menu & Stylesheet') }}</label>
        <select class="form-select" name="menustylesheetshowstatus" id="menuStylesheetShowStatus" aria-label="menuStylesheetShowStatus" required>
            @php
                $status1 = ['Enabled', 'Disabled'];
            @endphp
            @foreach ($status1 as $status)
                <option value="{{ $status }}" {{ $generals->menustylesheetshowstatus === $status ? 'selected' : '' }}>
                    {{ __($status) }}
                </option>
            @endforeach            
        </select>
        </div>
        <label class="input-group-text text-success" for="menuStylesheetShow">{{ __('Menu Stylesheet Code') }}</label>
        @if($generals->menustylesheetshowstatus == 'Enabled')
        <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="10" class="form-control" aria-label="menuStylesheetShow" readonly>{{ $generals->menustylesheetshow }}</textarea>
        </div>
        @else
        <textarea type="textarea" name="menustylesheetnotshow" id="menuStylesheetNotShow" rows="10" class="form-control" aria-label="menuStylesheetNotShow" readonly="true">{{ $generals->menustylesheetnotshow }}</textarea>
        </div>
        @endif
    </div>
</div>

<input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Update') }}">
<a href="{{ route('general.index') }}" class="btn btn-sm btn-danger">Cancel</a>
</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop