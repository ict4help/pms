@extends('layouts.app')

@section('content')

<?php
use Carbon\Carbon as Carbon;
?>

<?php use App\Models\Contract;?>

@if(Contract::isAdmin())

<title>{{ __('Contract') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Contract') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('contract.update', $contracts->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="customerContracts">{{ __('Customer') }}</label>
                <select class="form-select" name="customer" id="customerContracts" aria-label="customerContracts" required="true">
                    <option value="{{ $contracts->customer }}" selected>{!! $contracts->customerName['name'] ?? ''!!}</option>
                    @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="subjectContracts">{{ __('Subject') }}</label>
                <input type="text" name="subject" value="{{ $contracts->subject }}" id="subjectContracts" class="form-control" aria-label="subjectContracts" placeholder="" required="true">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="valueContracts">{{ __('Contract Value') }}</label>
                <input type="text" name="cvalue" value="{{ $contracts->cvalue }}" id="valueContracts" class="form-control" aria-label="valueContracts" placeholder="" required="true">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="ctypeContracts">{{ __('Contract Type') }}</label>
                <select class="form-select" name="ctype" id="ctypeContracts" aria-label="ctypeContracts" required="true">
                    <option value="{{ $contracts->ctype }}" selected>{!! $contracts->contractTypeName['ctypename'] ?? ''!!}</option>
                    @foreach($ctypes as $ctype) <option value="{{ $ctype->id }}">{{ $ctype->ctypename }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ Carbon::parse($contracts->start_date)->format('Y-m-d')}}" id="startDate" class="form-control" aria-label="startDate" placeholder="" required="true">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ Carbon::parse($contracts->end_date)->format('Y-m-d')}}" id="endDate" class="form-control" aria-label="endDate" placeholder="" required="true">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taskStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="taskStatus" aria-label="taskStatus" required="true">
                    <option value="{{ $contracts->status }}" selected>{{ $contracts->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="descriptionContracts">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptionContracts" class="form-control" aria-label="descriptionContracts" placeholder="" rows="10" required="true">{{ $contracts->description }}</textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('contract.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop