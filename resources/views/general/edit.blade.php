@extends('layouts.app')

@section('content')

<?php use App\Models\General;?>

@if(General::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('general.General') }}</title>

<div class="container-fluid shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('GENERAL') }} | {{ __('Edit') }}</b></div><hr>

<form enctype="multipart/form-data" method="POST" action="{{ route('general.update', $general->id) }}">
@csrf
@method('PUT')

<div class="row p-3">
    <div class="col-sm-12 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="appName">{{ __('Application Name') }}</label>
                    <input type="text" name="appname" value="{{ $general->appname }}" id="appName" class="form-control" aria-label="appName" required="true">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="licenseCode">{{ __('License Code') }}</label>
                    <input type="text" name="license" value="{{ $general->license }}" id="licenseCode" class="form-control" aria-label="licenseCode" required="true">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="imgHeight">{{ __('Logo Height (px)') }}</label>
                    <input type="text" name="imgheight" value="{{ $general->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight" required="true">
                </div>
            </div>
        </div>
    </div>        

    <div class="col-sm-6 col-md-3 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="imgWidth">{{ __('Logo Width (px)') }}</label>
                    <input type="text" name="imgwidth" value="{{ $general->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth" required="true">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="showRegPage">{{ __('Show Registration Page') }}</label>
                    <select class="form-select" name="showregpage" id="showRegPage" aria-label="showRegPage" readonly>
                        @php
                            $showregpage2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showregpage2 as $showregpage1)
                            <option value="{{ $showregpage1 }}" {{ $general->showregpage === $showregpage1 ? 'selected' : '' }}>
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
                    <input type="text" name="sitepath" value="{{ $general->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath" required="true">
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
                            <option value="{{ $showdoc1 }}" {{ $general->showdoc === $showdoc1 ? 'selected' : '' }}>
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
                            <option value="{{ $showdescr1 }}" {{ $general->showdescr === $showdescr1 ? 'selected' : '' }}>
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
                        <i class="bi bi-exclamation-circle text-danger fs-4" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('Add this to your server’s crontab to trigger the scheduler') }}" data-bs-content="{{ __('For cPanel<br>cd /home2/path/to/your/domain/folder && /usr/local/bin/ea-php82(or your domain php assigned) artisan check:invoice-alerts (then change this with our next 3 commands (check:project-alerts) and (check:task-alerts) and (check:todo-alerts)) >> /tmp/(e.g. InvoiceAlert and change the name for each schedule command like ProjectAlert...).log 2>&1<hr>for Local Server<br>') }}{{ $command }}"></i>&nbsp;
                        <select class="form-select" name="cron_job_status" id="cronSecretKey" aria-label="cronSecretKey" required>
                            @php
                                $status1 = ['Enabled', 'Disabled'];
                            @endphp
                            @foreach ($status1 as $status)
                                <option value="{{ $status }}" {{ $general->cron_job_status === $status ? 'selected' : '' }}>
                                    {{ __($status) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                    <span class="input-group-text" id="generate-key">Generate Random Key &nbsp;<!--  <i class="bi bi-plus-lg"> --></i><input type="text" name="cron_secret_key" value="{{ $general->cron_secret_key }}" maxlength="45" id="cronSecretKeyGen" class="form-control" aria-label="cronSecretKeyGen" readonly required></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 mt-4">
        @include('general.accordion')
    </div>

    <!-- {{ __('general.Google_Analytic') }} -->
    <div class="col-sm-12 col-md-6 mb-4">
        <div class="card text-start p-2">
        <div class="input-group">
        <label class="input-group-text text-success" for="googleAnalyticStatus">{{ __('Google Analytic Status') }}</label>
        <select class="form-select" name="googleanalyticstatus" id="googleAnalyticStatus" aria-label="googleAnalyticStatus" required>
            @php
                $status1 = ['Enabled', 'Disabled'];
            @endphp
            @foreach ($status1 as $status)
                <option value="{{ $status }}" {{ $general->googleanalyticstatus === $status ? 'selected' : '' }}>
                    {{ __($status) }}
                </option>
            @endforeach            
        </select>
        </div>
        <label class="input-group-text text-success" for="googleAnalytic">{{ __('Google Analytic Code') }}</label>
        @if($general->googleanalyticstatus == 'Enabled')
        <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('<!-- Google tag (gtag.js) --><script async src=https://www.googletagmanager.com/gtag/js?id=your_ID_here></script>...') }}" aria-label="googleAnalytic">{{ $general->googleanalytic }}</textarea>
        </div>
        @else
        <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('<!-- Google tag (gtag.js) --><script async src=https://www.googletagmanager.com/gtag/js?id=your_ID_here></script>...') }}" aria-label="googleAnalytic" readonly="true">{{ $general->googleanalytic }}</textarea>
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
                <option value="{{ $status }}" {{ $general->menustylesheetshowstatus === $status ? 'selected' : '' }}>
                    {{ __($status) }}
                </option>
            @endforeach            
        </select>
        </div>
        <label class="input-group-text text-success" for="menuStylesheetShow">{{ __('Menu Stylesheet Code') }}</label>
        @if($general->menustylesheetshowstatus == 'Enabled')
        <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="10" class="form-control" aria-label="menuStylesheetShow" readonly>{{ $general->menustylesheetshow }}</textarea>
        </div>
        @else
        <textarea type="textarea" name="menustylesheetnotshow" id="menuStylesheetNotShow" rows="10" class="form-control" aria-label="menuStylesheetNotShow" readonly="true">{{ $general->menustylesheetnotshow }}</textarea>
        </div>
        @endif
    </div>
</div>

<input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Update') }}">
<a href="{{ route('general.index') }}" class="btn btn-sm btn-danger">Cancel</a>
</form>

@elseif(General::isUser())
    @include('general.edit_for_user')
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop

@section('javascript')
<script>
    document.getElementById('generate-key').addEventListener('click', function() {
        function generateRandomKey(length = 45) {
            // Allowed characters: uppercase, lowercase, digits, dash, underscore
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-_';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return result;
        }

        const input = document.getElementById('cronSecretKeyGen');
        input.value = generateRandomKey();
    });
</script>
@endsection