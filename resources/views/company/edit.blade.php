@extends('layouts.app')

@section('title', __('Company | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Company::class))

<x-blade-header title="Company" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('company.update', $companies->id) }}">
    @csrf
    @method('PUT')
        
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">Company Details<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companieName">{{ __('Company Name') }}</label>
                        <input type="text" name="name" value="{{ $companies->name }}" id="companieName" class="form-control" aria-label="companieName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                        <input type="text" name="vatnr" value="{{ $companies->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                        <input type="text" name="cuinr" value="{{ $companies->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                        <input type="text" name="cifnr" value="{{ $companies->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('Phone Number') }}</label>
                        <input type="text" name="phonenumber" value="{{ $companies->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="countryID">{{ __('Country') }}</label>
                        <select class="form-select" name="country_id" id="countryID" aria-label="countryID" required="true">
                            <option value="{{ $companies->country_id }}" selected>{{ $companies->country_id }}</option>
                            @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                        <input type="text" name="city" value="{{ $companies->city }}" id="cityName" class="form-control" aria-label="cityName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                        <input type="text" name="zip" value="{{ $companies->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="emailCompany">{{ __('Email') }}</label>
                        <input type="text" name="email" value="{{ $companies->email }}" id="emailCompany" class="form-control" aria-label="emailCompany" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countyName">{{ __('County/Area') }}</label>
                        <input type="text" name="county" value="{{ $companies->county }}" id="countyName" class="form-control" aria-label="countyName" placeholder="" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                        <input type="text" name="address" value="{{ $companies->address }}" id="addressName" class="form-control" aria-label="addressName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankName">{{ __('Bank Name') }}</label>
                        <input type="text" name="bank_name" value="{{ $companies->bank_name }}" id="bankName" class="form-control" aria-label="bankName" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                        <input type="text" name="bank_account" value="{{ $companies->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="webSite">{{ __('Website') }}</label>
                        <input type="text" name="website" value="{{ $companies->website }}" id="webSite" class="form-control" aria-label="webSite" placeholder="" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('Curency') }}</label>
                        <select class="form-select" name="default_currency" id="defaultCurrency" aria-label="defaultCurrency" required="true">
                            <option value="{{ $companies->default_currency }}" selected>{!! $companies->currencyName['currencyname'] ?? ''!!}</option>
                            @foreach($curencies as $curency) <option value="{{ $curency->currencysymbol }}">{{ $curency->currencyname }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="statusCompany">{{ __('Status') }}</label>
                        <select class="form-select" name="status" id="statusCompany" aria-label="statusCompany" required>
                            @php
                                $status1 = ['Active', 'Inactive'];
                            @endphp
                            @foreach ($status1 as $status)
                                <option value="{{ $status }}" {{ $companies->status === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">Company Notes<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-1" for="noteCompany">{{ __('Notes') }}</label>
                        <textarea type="textarea" name="note" id="noteCompany" class="form-control" aria-label="noteCompany" placeholder="This will be visible in the Invoice footer page." rows="7">{{ $companies->note }}</textarea>
                    </div>

                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-1" for="termCompany">{{ __('Terms') }}</label>
                        <textarea type="textarea" name="term" id="termCompany" class="form-control" aria-label="termCompany" placeholder="This will be visible in the Invoice footer page." rows="7">{{ $companies->term }}</textarea>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('company.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop