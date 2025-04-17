@extends('layouts.app')

@section('content')

<?php use App\Models\General;?>

@if(General::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('general.General') }}</title>

<div class="container shadow p-2 text-start"> 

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
                        <input type="text" name="appname" value="{{ $generals->appname }}" id="appName" class="form-control" aria-label="appName" required="true">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="licenseCode">{{ __('License Code') }}</label>
                        <input type="text" name="license" value="{{ $generals->license }}" id="licenseCode" class="form-control" aria-label="licenseCode" required="true">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="imgHeight">{{ __('Logo Height (px)') }}</label>
                        <input type="text" name="imgheight" value="{{ $generals->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight" required="true">
                    </div>
                </div>
            </div>
        </div>        

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="imgWidth">{{ __('Logo Width (px)') }}</label>
                        <input type="text" name="imgwidth" value="{{ $generals->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth" required="true">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-6 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="showRegPage">{{ __('Show Registration Page') }}</label>
                        <select class="form-select" name="showregpage" value="{{ $generals->showregpage }}" id="showRegPage" aria-label="showRegPage" required="true">
                            <option value="{{ $generals->showregpage }}" selected>{{ $generals->showregpage }}</option>
                            <option value="YES">{{ __('YES') }}</option>
                            <option value="NO">{{ __('NO') }}</option>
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
                        <input type="text" name="sitepath" value="{{ $generals->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath" required="true">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="showDoc">{{ __('Show Documentation') }}</label>
                        <select class="form-select" name="showdoc" value="{{ $generals->showdoc }}" id="showDoc" aria-label="showDoc" required="true">
                            <option value="{{ $generals->showdoc }}" selected>{{ $generals->showdoc }}</option>
                            <option value="YES">{{ __('YES') }}</option>
                            <option value="NO">{{ __('NO') }}</option>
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
                        <select class="form-select" name="showdescr" value="{{ $generals->showdescr }}" id="showDescr" aria-label="showDescr" required="true">
                            <option value="{{ $generals->showdescr }}" selected>{{ $generals->showdescr }}</option>
                            <option value="YES">{{ __('YES') }}</option>
                            <option value="NO">{{ __('NO') }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{ __('general.Google_Analytic') }} -->
        <div class="col-sm-12 col-md-6 mb-4">
            <div class="card text-start p-2">
            <div class="input-group">
            <label class="input-group-text text-success" for="googleAnalyticStatus">{{ __('Google Analytic Status') }}</label>
            <select required class="form-select" name="googleanalyticstatus" id="googleAnalyticStatus" aria-label="googleAnalyticStatus">
                <option value="{{ $generals->googleanalyticstatus }}" selected require>{{ $generals->googleanalyticstatus }}</option>
                <option value="{{ ('Enabled') }}">{{ __('Enabled') }}</option>
                <option value="{{ ('Disabled') }}">{{ __('Disabled') }}</option>
            </select>
            </div>
            <label class="input-group-text text-success" for="googleAnalytic">{{ __('Google Analytic Code') }}</label>
            @if($generals->googleanalyticstatus == 'Enabled')
            <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('<!-- Google tag (gtag.js) --><script async src=https://www.googletagmanager.com/gtag/js?id=your_ID_here></script>...') }}" aria-label="googleAnalytic">{{ $generals->googleanalytic }}</textarea>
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
            <label class="input-group-text text-success" for="menuStylesheetShowStatus">{{ __('Menu Show Stylesheet Status') }}</label>
            <select required class="form-select" name="menustylesheetshowstatus" id="menuStylesheetShowStatus" aria-label="menuStylesheetShowStatus">
                <option value="{{ $generals->menustylesheetshowstatus }}" selected require>{{ $generals->menustylesheetshowstatus }}</option>
                <option value="{{ ('Enabled') }}">{{ __('Enabled') }}</option>
                <option value="{{ ('Disabled') }}">{{ __('Disabled') }}</option>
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

@elseif(General::isUser())
    @include('general.edit_for_user')
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop