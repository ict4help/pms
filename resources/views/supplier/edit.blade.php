@extends('layouts.app')

@section('content')

<?php use App\Models\Supplier;?>

@if(Supplier::isAdmin())

<title>{{ __('Supplier') }}</title>

<div class="shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Supplier') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('supplier.update', $supplier->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="supplierName">{{ __('Supplier Name') }}</label>
                <input type="text" name="name" value="{{ $supplier->name }}" id="supplierName" class="form-control" aria-label="supplierName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                <input type="text" name="vatnr" value="{{ $supplier->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                <input type="text" name="cuinr" value="{{ $supplier->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                <input type="text" name="cifnr" value="{{ $supplier->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryID">{{ __('Country') }}</label>
                <select class="form-select" name="country_id" id="countryID" aria-label="countryID" required>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}"
                            @if($country->id == $supplier->countryName['id']) selected @endif>
                            {{ $country->shortname }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countyName">{{ __('County/Area') }}</label>
                <input type="text" name="county" value="{{ $supplier->county }}" id="countyName" class="form-control" aria-label="countyName" placeholder="US-NY">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                <input type="text" name="city" value="{{ $supplier->city }}" id="cityName" class="form-control" aria-label="cityName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                <input type="text" name="zip" value="{{ $supplier->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="">
            </div>

            <div class="col-sm-8 mb-4">
                <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                <input type="text" name="address" value="{{ $supplier->address }}" id="addressName" class="form-control" aria-label="addressName" placeholder="">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="bankName">{{ __('Bank Name') }}</label>
                <input type="text" name="bank_name" value="{{ $supplier->bank_name }}" id="bankName" class="form-control" aria-label="bankName" placeholder="">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                <input type="text" name="bank_account" value="{{ $supplier->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="capitalStock">{{ __('Capital Stock') }}</label>
                <input type="text" name="capital_stock" value="{{ $supplier->capital_stock }}" id="capitalStock" class="form-control" aria-label="capitalStock" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneSupplier">{{ __('Phone') }}</label>
                <input type="text" name="phone" value="{{ $supplier->phone }}" id="phoneSupplier" class="form-control" aria-label="phoneSupplier" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="emailStock">{{ __('Email') }}</label>
                <input type="text" name="email" value="{{ $supplier->email }}" id="emailStock" class="form-control" aria-label="emailStock" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusSupplier">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusCompany" aria-label="statusCompany" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $supplier->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="termSupplier">{{ __('Terms') }}</label>
                <textarea type="textarea" name="term" id="termSupplier" class="form-control" aria-label="termSupplier" placeholder="" rows="7">{{ $supplier->term }}</textarea>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <!-- <label class="input-group mb-1" for="updatedBy">{{ __('Updated By') }}</label> -->
                <input type="text" hidden name="updated_by" value="{{ Auth::user()->id }}" id="updatedBy" class="form-control" aria-label="updatedBy" placeholder="">
            </div>
        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
        <a href="{{ route('supplier.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop