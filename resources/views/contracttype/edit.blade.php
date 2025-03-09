@extends('layouts.app')

@section('content')

<?php use App\Models\ContractType;?>

@if(ContractType::isAdmin())

<title>{{ __('Contract Type') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Contract Type') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('contracttype.update', $contracttypes->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="ctypeName">{{ __('Tax Name') }}</label>
                <input type="text" name="ctypename" value="{{ $contracttypes->ctypename }}" id="ctypeName" class="form-control" aria-label="ctypeName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="ctypeStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="ctypeStatus" aria-label="ctypeStatus" required="true">
                    <option value="{{ $contracttypes->status }}" selected>{{ $contracttypes->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('contracttype.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop