@extends('layouts.app')

@section('title', __('Supplier | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Supplier::class))

<x-blade-header title="Supplier" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('supplier.update', $supplier->id) }}">
    @csrf
    @method('PUT')

    <div class="text-start">
        <div class="row">
            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="supplierName">{{ __('Supplier Name') }}</label>
                <input type="text" name="name" maxlength="100" value="{{ $supplier->name }}" id="supplierName" class="form-control" aria-label="supplierName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="vatNr">{{ __('VAT Number') }}</label>
                <input type="text" name="vatnr" maxlength="45" value="{{ $supplier->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="cuiNr">{{ __('CUI Number') }}</label>
                <input type="text" name="cuinr" maxlength="45" value="{{ $supplier->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="cifNr">{{ __('CIF Number') }}</label>
                <input type="text" name="cifnr" maxlength="45" value="{{ $supplier->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" placeholder="" required>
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
                <input type="text" name="county" maxlength="45" value="{{ $supplier->county }}" id="countyName" class="form-control" aria-label="countyName" placeholder="US-NY" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="cityName">{{ __('City') }}</label>
                <input type="text" name="city" maxlength="45" value="{{ $supplier->city }}" id="cityName" class="form-control" aria-label="cityName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                <input type="text" name="zip" maxlength="45" value="{{ $supplier->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="" required>
            </div>

            <div class="col-sm-8 mb-4">
                <label class="input-group mb-1" for="addressName">{{ __('Address') }}</label>
                <input type="text" name="address" maxlength="100" value="{{ $supplier->address }}" id="addressName" class="form-control" aria-label="addressName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="bankName">{{ __('Bank Name') }}</label>
                <input type="text" name="bank_name" maxlength="45" value="{{ $supplier->bank_name }}" id="bankName" class="form-control" aria-label="bankName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="bankAccount">{{ __('Bank Account') }}</label>
                <input type="text" name="bank_account" maxlength="45" value="{{ $supplier->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="capitalStock">{{ __('Capital Stock') }}</label>
                <input type="number" step="any" name="capital_stock" value="{{ $supplier->capital_stock }}" id="capitalStock" class="form-control" aria-label="capitalStock" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneSupplier">{{ __('Phone') }}</label>
                <input type="text" name="phone" maxlength="19" value="{{ $supplier->phone }}" id="phoneSupplier" class="form-control" aria-label="phoneSupplier" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="emailSupplier">{{ __('Email') }}</label>
                <input type="text" name="email" maxlength="45" value="{{ $supplier->email }}" id="emailSupplier" class="form-control" aria-label="emailSupplier" placeholder="" required>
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
                <textarea type="textarea" name="term" id="termSupplier" class="form-control" aria-label="termSupplier" placeholder="" required rows="7">{{ $supplier->term }}</textarea>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <!-- <label class="input-group mb-1" for="updatedBy">{{ __('Updated By') }}</label> -->
                <input type="text" hidden name="updated_by" value="{{ Auth::user()->id }}" id="updatedBy" class="form-control" aria-label="updatedBy" placeholder="" required>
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
    {{ __('Forbiden access') }}
    </div>
@endif
@stop