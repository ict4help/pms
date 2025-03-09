@extends('layouts.app')

@section('content')

<?php use App\Models\Country;?>

@if(Country::isAdmin())

<title>{{ __('Country') }}</title>

<div class="container shadow p-2 text-start">

<div class="text-left fs-4"><b>{{ __('Country') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('country.update', $countries->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeShort">{{ __('Code Short') }}</label>
                <input type="text" name="countrycodeshort" value="{{ $countries->countrycodeshort }}" id="countryCodeShort" class="form-control" aria-label="countryCodeShort" required="true" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeLong">{{ __('Code Long') }}</label>
                <input type="text" name="countrycodelong" value="{{ $countries->countrycodelong }}" id="countryCodeLong" class="form-control" aria-label="countryCodeLong" required="true" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="shortName">{{ __('Short Name') }}</label>
                <input type="text" name="shortname" value="{{ $countries->shortname }}" id="shortName" class="form-control" aria-label="shortName" required="true" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="longName">{{ __('Long Name') }}</label>
                <input type="text" name="longname" value="{{ $countries->longname }}" id="longName" class="form-control" aria-label="longName" required="true" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="codeCaen">{{ __('Code CAEN') }}</label>
                <input type="text" name="codecaen" value="{{ $countries->codecaen }}" id="codeCaen" class="form-control" aria-label="codeCaen" required="true" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneCode">{{ __('Phone Prefix') }}</label>
                <input type="text" name="phonecode" value="{{ $countries->phonecode }}" id="phoneCode" class="form-control" aria-label="phoneCode" required="true" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="urlSuffix">{{ __('URL suffix') }}</label>
                <input type="text" name="urlsuffix" value="{{ $countries->urlsuffix }}" id="urlSuffix" class="form-control" aria-label="urlSuffix" required="true" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusCountry">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusCountry" aria-label="statusCountry" required="true">
                    <option value="{{ $countries->status }}" selected>{{ $countries->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('country.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop