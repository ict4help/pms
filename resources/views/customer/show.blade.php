@extends('layouts.app')

@section('content')

<?php use App\Models\Customer;?>

@if(Customer::isUser())

<title>{{ __('Customer') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Customer') }} | {{ __('Show') }}</b></div><hr>
        
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">Customer Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-6 col-md-6 mb-2">
                        <label class="input-group mb-1" for="customerName">{{ __('Customer Name') }}</label>
                        <input type="text" name="name" value="{{ $customers->name }}" id="customerName" class="form-control" aria-label="customerName" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                        <input type="text" name="vatnr" value="{{ $customers->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                        <input type="text" name="cuinr" value="{{ $customers->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" disabled>
                    </div>

                    <div class="col-sm-4 col-md-6 mb-2">
                        <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                        <input type="text" name="cifnr" value="{{ $customers->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" disabled>
                    </div>

                    <div class="col-sm-2 col-md-6 mb-2">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('Phone Number') }}</label>
                        <input type="text" name="phonenumber" value="{{ $customers->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-4">
                        <label class="input-group mb-1" for="emailCustomer">{{ __('Email') }}</label>
                        <input type="text" name="email" id="emailCustomer" value="{{ $customers->email }}"  class="form-control" aria-label="emailCustomer" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countryID">{{ __('Country') }}</label>
                        <select class="form-select" name="country_id" id="countryID" aria-label="countryID" disabled>
                            <option value="{{ $customers->country_id }}" selected>{{ $customers->country_id }}</option>
                            @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                        <input type="text" name="city" value="{{ $customers->city }}" id="cityName" class="form-control" aria-label="cityName" disabled>
                    </div>

                    <div class="col-sm-2 col-md-6 mb-2">
                        <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                        <input type="text" name="zip" value="{{ $customers->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" disabled>
                    </div>

                    <div class="col-sm-2 col-md-6 mb-2">
                        <label class="input-group mb-1" for="countyName">{{ __('County/Area') }}</label>
                        <input type="text" name="county" value="{{ $customers->county }}" id="countyName" class="form-control" aria-label="countyName" disabled>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-2">
                        <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                        <input type="text" name="address" value="{{ $customers->address }}" id="addressName" class="form-control" aria-label="addressName" disabled>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-2">
                        <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                        <input type="text" name="bank_account" value="{{ $customers->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="capitalStock">{{ __('Capital Stock') }}</label>
                        <input type="text" name="capital_stock" value="{{ $customers->capital_stock }}" id="capitalStock" class="form-control" aria-label="capitalStock" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="webSite">{{ __('Website') }}</label>
                        <input type="text" name="website" value="{{ $customers->website }}" id="webSite" class="form-control" aria-label="webSite" disabled>
                    </div>

                    <div class="col-sm-2 col-md-6 mb-2">
                        <label class="input-group mb-1" for="statusCustomer">{{ __('Status') }}</label>
                        <select class="form-select" name="status" id="statusCustomer" aria-label="statusCustomer" disabled>
                            <option value="{{ $customers->status }}" selected>{{ $customers->status }}</option>
                            <option value="Active">{{ __('Active') }}</option>
                            <option value="Inactive">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

<div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">Billing Details<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-2 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingCountry">{{ __('Billing Country') }}</label>
                        <select class="form-select" name="billing_country" id="billingCountry" aria-label="billingCountry" disabled>
                            <option value="{{ $customers->billing_country }}" selected>{{ $customers->billing_country }}</option>
                            @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingCounty">{{ __('Billing County/Area') }}</label>
                        <input type="text" name="billing_county" value="{{ $customers->billing_county }}" id="billingCounty" class="form-control" aria-label="billingCounty" disabled>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-2">
                        <label class="input-group mb-1" for="billingAddress">{{ __('Billing Address') }}</label>
                        <input type="text" name="billing_address" value="{{ $customers->billing_address }}" id="billingAddress" class="form-control" aria-label="billingAddress" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingCity">{{ __('Billing City') }}</label>
                        <input type="text" name="billing_city" value="{{ $customers->billing_city }}" id="billing_city" class="form-control" aria-label="billing_city" disabled>
                    </div>


                    <div class="col-sm-2 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingZIP">{{ __('Billing ZIP') }}</label>
                        <input type="text" name="billing_zip" value="{{ $customers->billing_zip }}" id="billingZIP" class="form-control" aria-label="billingZIP" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="longitudePosition">{{ __('Longitude') }}</label>
                        <input type="text" name="longitude" value="{{ $customers->longitude }}" id="longitudePosition" class="form-control" aria-label="longitudePosition" disabled>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="latitudePosition">{{ __('Latitude') }}</label>
                        <input type="text" name="latitude" value="{{ $customers->latitude }}" id="latitudePosition" class="form-control" aria-label="latitudePosition" disabled>
                    </div>

                    <div class="col-sm-1 col-md-6 mb-2">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('Curency') }}</label>
                        <select class="form-select" name="default_currency" id="defaultCurrency" aria-label="defaultCurrency" disabled>
                            <option value="{{ $customers->default_currency }}" selected>{{ $customers->default_currency }}</option>
                            @foreach($curencies as $curency) <option value="{{ $curency->currencysymbol }}">{{ $curency->currencyname }}</option>@endforeach
                        </select>
                    </div>

                     <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="currencyPosition">{{ __('Currency Position') }}</label>
                        <select class="form-select" name="currency_position" id="currencyPosition" aria-label="currencyPosition" disabled>
                            <option value="{{ $customers->currency_position }}" selected>{{ $customers->currency_position }}</option>
                            <option value="Before">{{ __('Before') }}</option>
                            <option value="After">{{ __('After') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-2">
                        <label class="input-group mb-1" for="licenseKey">{{ __('License Key') }}</label>
                        <input type="text" name="license_key" value="{{ $customers->license_key }}" id="licenseKey" class="form-control" aria-label="licenseKey" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
            <a href="{{ route('customer.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop