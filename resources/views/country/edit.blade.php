@extends('layouts.app')

@section('title', __('Country | Edit'))

@section('content')

@if(Auth::user()->role_id == 1)

<x-blade-header title="Country" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('country.update', $country->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeShort">{{ __('Code Short') }}</label>
                <input type="text" name="countrycodeshort" maxlength="2" value="{{ $country->countrycodeshort }}" id="countryCodeShort" class="form-control" aria-label="countryCodeShort" required="true" placeholder="USA">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeLong">{{ __('Code Long') }}</label>
                <input type="text" name="countrycodelong" maxlength="3" value="{{ $country->countrycodelong }}" id="countryCodeLong" class="form-control" aria-label="countryCodeLong" required="true" placeholder="USA">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="shortName">{{ __('Short Name') }}</label>
                <input type="text" name="shortname" maxlength="45" value="{{ $country->shortname }}" id="shortName" class="form-control" aria-label="shortName" required="true" placeholder="United States">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="longName">{{ __('Long Name') }}</label>
                <input type="text" name="longname" maxlength="80" value="{{ $country->longname }}" id="longName" class="form-control" aria-label="longName" required="true" placeholder="United States of America">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="codeCaen">{{ __('Code CAEN') }}</label>
                <input type="text" name="codecaen" maxlength="4" value="{{ $country->codecaen }}" id="codeCaen" class="form-control" aria-label="codeCaen" required="true" placeholder="840">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneCode">{{ __('Phone Prefix') }}</label>
                <input type="text" name="phonecode" maxlength="8" value="{{ $country->phonecode }}" id="phoneCode" class="form-control" aria-label="phoneCode" required="true" placeholder="253">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="urlSuffix">{{ __('URL suffix') }}</label>
                <input type="text" name="urlsuffix" maxlength="5" value="{{ $country->urlsuffix }}" id="urlSuffix" class="form-control" aria-label="urlSuffix" required="true" placeholder=".us - NONE">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusCountry">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusCountry" aria-label="statusCountry" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $country->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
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
    {{ __('Forbiden access') }}
    </div>
@endif
@stop