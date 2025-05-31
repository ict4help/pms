@extends('layouts.app')

@section('content')

<?php use App\Models\Customer;?>

@if(Customer::isAdmin())

<title>{{ __('Customer') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Customer') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('customer.update', $customer->id) }}">
    @csrf
    @method('PUT')
        
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">Customer Details<hr>
            <div class="border p-2 align-items-start">
        <div class="row">
            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="customerName">{{ __('Customer Name') }}</label>
                <input type="text" name="name" value="{{ $customer->name }}" id="customerName" class="form-control" aria-label="customerName" placeholder="">
            </div>

            <div class="col-sm-3 col-md-6 mb-2">
                <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                <input type="text" name="vatnr" value="{{ $customer->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" placeholder="">
            </div>

            <div class="col-sm-3 col-md-6 mb-2">
                <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                <input type="text" name="cuinr" value="{{ $customer->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="">
            </div>

            <div class="col-sm-4 col-md-6 mb-2">
                <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                <input type="text" name="cifnr" value="{{ $customer->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" placeholder="">
            </div>

            <div class="col-sm-2 col-md-6 mb-2">
                <label class="input-group mb-1" for="phoneNumber">{{ __('Phone Number') }}</label>
                <input type="text" name="phonenumber" value="{{ $customer->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="">
            </div>

            <div class="col-sm-3 col-md-6 mb-4">
                <label class="input-group mb-1" for="emailCustomer">{{ __('Email') }}</label>
                <input type="text" name="email" id="emailCustomer" value="{{ $customer->email }}"  class="form-control" aria-label="emailCustomer" placeholder="">
            </div>

            <div class="col-sm-3 col-md-6 mb-2">
                <label class="input-group mb-1" for="countryID">{{ __('Country') }}</label>
                <select class="form-select" name="country_id" id="countryID" aria-label="countryID" required="true">
                    <option value="{{ $customer->country_id }}" selected>{{ $customer->country_id }}</option>
                    @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-3 col-md-6 mb-2">
                <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                <input type="text" name="city" value="{{ $customer->city }}" id="cityName" class="form-control" aria-label="cityName" placeholder="">
            </div>

            <div class="col-sm-2 col-md-6 mb-2">
                <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                <input type="text" name="zip" value="{{ $customer->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="">
            </div>

            <div class="col-sm-2 col-md-6 mb-2">
                <label class="input-group mb-1" for="countyName">{{ __('County/Area') }}</label>
                <input type="text" name="county" value="{{ $customer->county }}" id="countyName" class="form-control" aria-label="countyName" placeholder="">
            </div>

            <div class="col-sm-12 col-md-12 mb-2">
                <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                <input type="text" name="address" value="{{ $customer->address }}" id="addressName" class="form-control" aria-label="addressName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="bankName">{{ __('Bank Name') }}</label>
                <input type="text" name="bank_name" value="{{ $customer->bank_name }}" id="bankName" class="form-control" aria-label="bankName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                <input type="text" name="bank_account" value="{{ $customer->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="">
            </div>

            <div class="col-sm-3 col-md-6 mb-2">
                <label class="input-group mb-1" for="webSite">{{ __('Website') }}</label>
                <input type="text" name="website" value="{{ $customer->website }}" id="webSite" class="form-control" aria-label="webSite" placeholder="">
            </div>

            <div class="col-sm-2 col-md-6 mb-2">
                <label class="input-group mb-1" for="statusCustomer">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusCustomer" aria-label="statusCustomer" required="true">
                    <option value="{{ $customer->status }}" selected>{{ $customer->status }}</option>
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
                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingCountry">{{ __('Billing Country') }}</label>
                        <select class="form-select" name="billing_country" id="billingCountry" aria-label="billingCountry" required="true">
                            <option value="{{ $customer->billing_country }}" selected>{{ $customer->billing_country }}</option>
                            @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-4 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingCounty">{{ __('Billing County/Area') }}</label>
                        <input type="text" name="billing_county" value="{{ $customer->billing_county }}" id="billingCounty" class="form-control" aria-label="billingCounty" placeholder="">
                    </div>

                    <div class="col-sm-12 col-md-12 mb-2">
                        <label class="input-group mb-1" for="billingAddress">{{ __('Billing Address') }}</label>
                        <input type="text" name="billing_address" value="{{ $customer->billing_address }}" id="billingAddress" class="form-control" aria-label="billingAddress" placeholder="">
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingCity">{{ __('Billing City') }}</label>
                        <input type="text" name="billing_city" value="{{ $customer->billing_city }}" id="billing_city" class="form-control" aria-label="billing_city" placeholder="">
                    </div>


                    <div class="col-sm-4 col-md-6 mb-2">
                        <label class="input-group mb-1" for="billingZIP">{{ __('Billing ZIP') }}</label>
                        <input type="text" name="billing_zip" value="{{ $customer->billing_zip }}" id="billingZIP" class="form-control" aria-label="billingZIP" placeholder="">
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="longitudePosition">{{ __('Longitude') }}</label>
                        <input type="text" name="longitude" value="{{ $customer->longitude }}" id="longitudePosition" class="form-control" aria-label="longitudePosition" placeholder="">
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="latitudePosition">{{ __('Latitude') }}</label>
                        <input type="text" name="latitude" value="{{ $customer->latitude }}" id="latitudePosition" class="form-control" aria-label="latitudePosition" placeholder="">
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('Curency') }}</label>
                        <select class="form-select" name="default_currency" id="defaultCurrency" aria-label="defaultCurrency" required="true">
                            <option value="{{ $customer->default_currency }}" selected>{{ $customer->default_currency }}</option>
                            @foreach($curencies as $curency) <option value="{{ $curency->currencysymbol }}">{{ $curency->currencyname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-3 col-md-6 mb-2">
                        <label class="input-group mb-1" for="currencyPosition">{{ __('Currency Position') }}</label>
                        <select class="form-select" name="currency_position" id="currencyPosition" aria-label="currencyPosition" required="true">
                            <option value="{{ $customer->currency_position }}" selected>{{ $customer->currency_position }}</option>
                            <option value="Before">{{ __('Before') }}</option>
                            <option value="After">{{ __('After') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-2">
                        <label class="input-group mb-1" for="licenseKey">{{ __('License Key') }}</label>
                        <input type="text" name="license_key" value="{{ $customer->license_key }}" id="licenseKey" class="form-control" aria-label="licenseKey" placeholder="">
                    </div>

                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-2" for="termCustomer">{{ __('Terms') }}</label>
                        <textarea type="textarea" name="term" id="termCustomer" class="form-control" aria-label="termCustomer" placeholder="Add an agreement with the customer e.g. Payment 15 Days from the date of invoice. The invoice serves as a contract and failure to pay on time incurs penalties of 0.15% per day. This will be visible in the Invoice footer page." rows="7">{{ $customer->term }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('customer.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop