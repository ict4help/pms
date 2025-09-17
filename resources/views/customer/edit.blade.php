@extends('layouts.app')

@section('title', __('Customer | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Customer::class))

<div class="shadow p-2 text-start"> 

    <div class="text-left fs-4"><b>{{ __('Customer') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('customer.update', $customer->id) }}">
    @csrf
    @method('PUT')
        
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-4">Customer Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="customerName">{{ __('Customer Name') }}</label>
                        <input type="text" name="name" value="{{ $customer->name }}" id="customerName" class="form-control" aria-label="customerName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                        <input type="text" name="vatnr" value="{{ $customer->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                        <input type="text" name="cuinr" value="{{ $customer->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                        <input type="text" name="cifnr" value="{{ $customer->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('Phone Number') }}</label>
                        <input type="text" name="phonenumber" value="{{ $customer->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="emailCustomer">{{ __('Email') }}</label>
                        <input type="text" name="email" id="emailCustomer" value="{{ $customer->email }}"  class="form-control" aria-label="emailCustomer" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countryID">{{ __('Country') }}</label>
                        <select class="form-select" name="country_id" id="countryID" aria-label="countryID" required>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}"
                                    @if($country->id == $customer->countryName['id']) selected @endif>
                                    {{ $country->shortname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                        <input type="text" name="city" value="{{ $customer->city }}" id="cityName" class="form-control" aria-label="cityName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                        <input type="text" name="zip" value="{{ $customer->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countyName">{{ __('County/Area') }}</label>
                        <input type="text" name="county" value="{{ $customer->county }}" id="countyName" class="form-control" aria-label="countyName" placeholder="" required>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-4">
                        <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                        <input type="text" name="address" value="{{ $customer->address }}" id="addressName" class="form-control" aria-label="addressName" placeholder="">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankName">{{ __('Bank Name') }}</label>
                        <input type="text" name="bank_name" value="{{ $customer->bank_name }}" id="bankName" class="form-control" aria-label="bankName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                        <input type="text" name="bank_account" value="{{ $customer->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="webSite">{{ __('Website') }}</label>
                        <input type="text" name="website" value="{{ $customer->website }}" id="webSite" class="form-control" aria-label="webSite" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="statusCustomer">{{ __('Status') }}</label>
                        <select class="form-select" name="status" id="statusCompany" aria-label="statusCompany" required>
                            @php
                                $status1 = ['Active', 'Inactive'];
                            @endphp
                            @foreach ($status1 as $status)
                                <option value="{{ $status }}" {{ $customer->status === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach            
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
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}"
                                    @if($country->id == $customer->countryName['id']) selected @endif>
                                    {{ $country->shortname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="billingCounty">{{ __('Billing County/Area') }}</label>
                        <input type="text" name="billing_county" value="{{ $customer->billing_county }}" id="billingCounty" class="form-control" aria-label="billingCounty" placeholder="" required>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-4">
                        <label class="input-group mb-1" for="billingAddress">{{ __('Billing Address') }}</label>
                        <input type="text" name="billing_address" value="{{ $customer->billing_address }}" id="billingAddress" class="form-control" aria-label="billingAddress" placeholder="">
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="billingCity">{{ __('Billing City') }}</label>
                        <input type="text" name="billing_city" value="{{ $customer->billing_city }}" id="billing_city" class="form-control" aria-label="billing_city" placeholder="" required>
                    </div>


                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="billingZIP">{{ __('Billing ZIP') }}</label>
                        <input type="text" name="billing_zip" value="{{ $customer->billing_zip }}" id="billingZIP" class="form-control" aria-label="billingZIP" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="longitudePosition">{{ __('Longitude') }}</label>
                        <input type="text" name="longitude" value="{{ $customer->longitude }}" id="longitudePosition" class="form-control" aria-label="longitudePosition" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="latitudePosition">{{ __('Latitude') }}</label>
                        <input type="text" name="latitude" value="{{ $customer->latitude }}" id="latitudePosition" class="form-control" aria-label="latitudePosition" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('Curency') }}</label>
                        <select class="form-select" name="default_currency" id="defaultCurrency" aria-label="defaultCurrency" required>
                            @foreach($currencies as $currency)
                                <option value="{{ $currency->id }}"
                                    @if($currency->id == $customer->customerCurrency['id']) selected @endif>
                                    {{ $currency->currencyname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="currencyPosition">{{ __('Currency Position') }}</label>
                        <select class="form-select" name="currency_position" id="statusCompany" aria-label="statusCompany" required>
                            @php
                                $currencyposition1 = ['Before', 'After'];
                            @endphp
                            @foreach ($currencyposition1 as $currencyposition)
                                <option value="{{ $currencyposition }}" {{ $customer->currency_position === $currencyposition ? 'selected' : '' }}>
                                    {{ $currencyposition }}
                                </option>
                            @endforeach            
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-12 mb-4">
                        <label class="input-group mb-1" for="licenseKey">{{ __('License Key') }}</label>
                        <input type="text" name="license_key" value="{{ $customer->license_key }}" id="licenseKey" class="form-control" aria-label="licenseKey" placeholder="" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="termCustomer">{{ __('Terms') }}</label>
                        <textarea type="textarea" name="term" id="termCustomer" class="form-control" aria-label="termCustomer" placeholder="Add an agreement with the customer e.g. Payment 15 Days from the date of invoice. The invoice serves as a contract and failure to pay on time incurs penalties of 0.15% per day. This will be visible in the Invoice footer page." rows="5">{{ $customer->term }}</textarea>
                    </div>

                    <div class="col-sm-6 col-md-4 mb-4">
                        <!-- <label class="input-group mb-1" for="updatedBy">{{ __('Updated By') }}</label> -->
                        <input type="text" hidden name="updated_by" value="{{ Auth::user()->id }}" id="updatedBy" class="form-control" aria-label="updatedBy" placeholder="">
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