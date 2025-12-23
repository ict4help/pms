@extends('layouts.app')

@section('title', __('Country | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\Country::class))

<x-blade-header title="Country" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeShort">{{ __('Code Short') }}</label>
                <input type="text" name="countrycodeshort" value="{{ $country->countrycodeshort }}" id="countryCodeShort" class="form-control" aria-label="countryCodeShort" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeLong">{{ __('Code Long') }}</label>
                <input type="text" name="countrycodelong" value="{{ $country->countrycodelong }}" id="countryCodeLong" class="form-control" aria-label="countryCodeLong" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="shortName">{{ __('Short Name') }}</label>
                <input type="text" name="shortname" value="{{ $country->shortname }}" id="shortName" class="form-control" aria-label="shortName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="longName">{{ __('Long Name') }}</label>
                <input type="text" name="longname" value="{{ $country->longname }}" id="longName" class="form-control" aria-label="longName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="codeCaen">{{ __('Code CAEN') }}</label>
                <input type="text" name="codecaen" value="{{ $country->codecaen }}" id="codeCaen" class="form-control" aria-label="codeCaen" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneCode">{{ __('Phone Prefix') }}</label>
                <input type="text" name="phonecode" value="{{ $country->phonecode }}" id="phoneCode" class="form-control" aria-label="phoneCode" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="urlSuffix">{{ __('URL suffix') }}</label>
                <input type="text" name="urlsuffix" value="{{ $country->urlsuffix }}" id="urlSuffix" class="form-control" aria-label="urlSuffix" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusCountry">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusCountry" aria-label="statusCountry" disabled>
                    <option value="{{ $country->status }}" selected>{{ $country->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>

            <a href="{{ route('country.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop