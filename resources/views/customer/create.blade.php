@extends('layouts.app')

@section('title', __('Customer | Create'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Customer::class))

<div class="shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Customer') }} | {{ __('Create') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('customer.store') }}">
    @csrf

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-4">Customer Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="customerName">{{ __('Customer Name') }}</label>
                        <input type="text" name="name" id="customerName" class="form-control" aria-label="customerName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                        <input type="text" name="vatnr" id="vatNr" class="form-control" aria-label="vatNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                        <input type="text" name="cuinr" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                        <input type="text" name="cifnr" id="cifNr" class="form-control" aria-label="cifNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('Phone Number') }}</label>
                        <input type="text" name="phonenumber" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="emailCustomer">{{ __('Email') }}</label>
                        <input type="text" name="email" id="emailCustomer" class="form-control" aria-label="emailCustomer" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countryID">{{ __('Country') }}</label>
                        <select class="form-select" name="country_id" id="countryID" aria-label="countryID" required>
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            @foreach($countries as $country) <option value="{{ $country->id }}">{{ $country->shortname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                        <input type="text" name="city" id="cityName" class="form-control" aria-label="cityName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                        <input type="text" name="zip" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countyName">{{ __('County/Area') }}</label>
                        <input type="text" name="county" id="countyName" class="form-control" aria-label="countyName" placeholder="" required>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-4">
                        <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                        <input type="text" name="address" id="addressName" class="form-control" aria-label="addressName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankName">{{ __('Bank Name') }}</label>
                        <input type="text" name="bank_name" id="bankName" class="form-control" aria-label="bankName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                        <input type="text" name="bank_account" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="webSite">{{ __('Website') }}</label>
                        <input type="text" name="website" id="webSite" class="form-control" aria-label="webSite" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="statusCustomer">{{ __('Status') }}</label>
                        <select class="form-select" name="status" id="statusCustomer" aria-label="statusCustomer" required>
                            <!-- <option value="" disabled selected>{{ __('Select an option...') }}</option> -->
                            <option value="Active">{{ __('Active') }}</option>
                            <option value="Inactive">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">Billing Details<hr>
            <div class="border p-2 align-items-start mb-4">
                <div class="row">
                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="billingCountry">{{ __('Billing Country') }}</label>
                        <select class="form-select" name="billing_country" id="billingCountry" aria-label="billingCountry" required>
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="billingCounty">{{ __('Billing County/Area') }}</label>
                        <input type="text" name="billing_county" id="billingCounty" class="form-control" aria-label="billingCounty" placeholder="" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="billingAddress">{{ __('Billing Address') }}</label>
                        <input type="text" name="billing_address" id="billingAddress" class="form-control" aria-label="billingAddress" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="billingCity">{{ __('Billing City') }}</label>
                        <input type="text" name="billing_city" id="billing_city" class="form-control" aria-label="billing_city" placeholder="" required>
                    </div>


                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="billingZIP">{{ __('Billing ZIP') }}</label>
                        <input type="text" name="billing_zip" id="billingZIP" class="form-control" aria-label="billingZIP" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="longitudePosition">{{ __('Longitude') }}</label>
                        <input type="text" name="longitude" id="longitudePosition" class="form-control" aria-label="longitudePosition" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="latitudePosition">{{ __('Latitude') }}</label>
                        <input type="text" name="latitude" id="latitudePosition" class="form-control" aria-label="latitudePosition" placeholder="">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('Curency') }}</label>
                        <select class="form-select" name="default_currency" id="defaultCurrency" aria-label="defaultCurrency" required>
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            @foreach($curencies as $curency) <option value="{{ $curency->currencysymbol }}">{{ $curency->currencyname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="currencyPosition">{{ __('Currency Position') }}</label>
                        <select class="form-select" name="currency_position" id="currencyPosition" aria-label="currencyPosition" required>
                            <option value="" disabled selected>{{ __('Select an option...') }}</option>
                            <option value="Before">{{ __('Before') }}</option>
                            <option value="After">{{ __('After') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-4">
                        <label class="input-group mb-1" for="licenseKey">{{ __('License Key') }}</label>
                        <input type="text" name="license_key" id="licenseKey" class="form-control" aria-label="licenseKey" placeholder="" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="termCustomer">{{ __('Terms') }}</label>
                        <textarea type="textarea" name="term" id="termCustomer" class="form-control" aria-label="termCustomer" placeholder="Add an agreement with the customer e.g. Payment 15 Days from the date of invoice. The invoice serves as a contract and failure to pay on time incurs penalties of 0.15% per day. This will be visible in the Invoice footer page." rows="5"></textarea>
                    </div>

                    <div class="col-sm-6 col-md-4 mb-4">
                        <!-- <label class="input-group mb-1" for="createdBby">{{ __('Created By') }}</label> -->
                        <input type="text" hidden name="created_by" value="{{ Auth::user()->id }}" id="createdBby" class="form-control" aria-label="createdBby" placeholder="">
                    </div>
                </div>
            </div>
        </div>
    </div>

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