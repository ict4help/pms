@extends('layouts.app')

@section('content')

<?php use App\Models\Supplier;?>

@if(Supplier::isAdmin())

<title>{{ __('Supplier') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Supplier') }} | {{ __('View') }}</b></div><hr>

    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="supplierName">{{ __('Supplier Name') }}</label>
                <input type="text" name="name" value="{{ $suppliers->name }}" id="supplierName" class="form-control" aria-label="supplierName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 col-md-4 mb-4">
                <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                <input type="text" name="vatnr" value="{{ $suppliers->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" disabled>
            </div>

            <div class="col-sm-6 col-md-4 col-md-4 mb-4">
                <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                <input type="text" name="cuinr" value="{{ $suppliers->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" disabled>
            </div>

            <div class="col-sm-6 col-md-4 col-md-4 mb-4">
                <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                <input type="text" name="cifnr" value="{{ $suppliers->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" disabled>
            </div>

            <div class="col-sm-6 col-md-4 col-md-4 mb-4">
                <label class="input-group mb-1" for="countrySupplier">{{ __('Country') }}</label>
                <input type="text" name="country" value="{{ $suppliers->country }}" id="countrySupplier" class="form-control" aria-label="countrySupplier" disabled>
            </div>

            <div class="col-sm-6 col-md-4 col-md-4 mb-4">
                <label class="input-group mb-1" for="countyName">{{ __('County/Area') }}</label>
                <input type="text" name="county" value="{{ $suppliers->county }}" id="countyName" class="form-control" aria-label="countyName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 col-md-4 mb-4">
                <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                <input type="text" name="city" value="{{ $suppliers->city }}" id="cityName" class="form-control" aria-label="cityName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 col-md-4 mb-4">
                <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                <input type="text" name="zip" value="{{ $suppliers->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                <input type="text" name="address" value="{{ $suppliers->address }}" id="addressName" class="form-control" aria-label="addressName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="bankName">{{ __('Bank Name') }}</label>
                <input type="text" name="bank_name" value="{{ $suppliers->bank_name }}" id="bankName" class="form-control" aria-label="bankName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                <input type="text" name="bank_account" value="{{ $suppliers->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="capitalStock">{{ __('Capital Stock') }}</label>
                <input type="text" name="capital_stock" value="{{ $suppliers->capital_stock }}" id="capitalStock" class="form-control" aria-label="capitalStock" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneSupplier">{{ __('Phone') }}</label>
                <input type="text" name="phone" value="{{ $suppliers->phone }}" id="phoneSupplier" class="form-control" aria-label="phoneSupplier" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="emailStock">{{ __('Email') }}</label>
                <input type="text" name="email" value="{{ $suppliers->email }}" id="emailStock" class="form-control" aria-label="emailStock" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusSupplier">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="statusSupplier" aria-label="statusSupplier" disabled>
                    <option value="{{ $suppliers->status }}" selected>{{ $suppliers->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="termSupplier">{{ __('Terms') }}</label>
                <textarea type="textarea" name="term" id="termSupplier" class="form-control" aria-label="termSupplier" placeholder="" rows="7">{{ $suppliers->term }}</textarea>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <!-- <label class="input-group mb-1" for="createdBby">{{ __('Created By') }}</label> -->
                <input type="text" hidden name="created_by" value="{{ Auth::user()->id }}" id="createdBby" class="form-control" aria-label="createdBby" disabled>
            </div>
        </div>
    </div>
    
        <a href="{{ route('supplier.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop