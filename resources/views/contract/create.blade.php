@extends('layouts.app')

@section('content')

<?php use App\Models\Contract;?>

@if(Contract::isAdmin())

<title>{{ __('Contract') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Contract') }} | {{ __('Create') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('contract.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="customerContract">{{ __('Customer') }}</label>
                <select class="form-select" name="customer" id="customerContract" aria-label="customerContract" required="true">
                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
                    @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="subjectContract">{{ __('Subject') }}</label>
                <input type="text" name="subject" id="subjectContract" class="form-control" aria-label="subjectContract" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="valueContract">{{ __('Contract Value') }}</label>
                <input type="text" name="cvalue" id="valueContract" class="form-control" aria-label="valueContract" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="ctypeContract">{{ __('Contract Type') }}</label>
                <select class="form-select" name="ctype" id="ctypeContract" aria-label="ctypeContract" required="true">
                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
                    @foreach($ctypes as $ctype) <option value="{{ $ctype->id }}">{{ $ctype->ctypename }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" id="startDate" class="form-control" aria-label="startDate" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" id="endDate" class="form-control" aria-label="endDate" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="taskStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="taskStatus" aria-label="taskStatus" required="true">
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="descriptionContract">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptionContract" class="form-control" aria-label="descriptionContract" placeholder="" rows="10"></textarea>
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