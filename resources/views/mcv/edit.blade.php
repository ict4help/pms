@extends('layouts.app')

@section('content')

<?php use App\Models\MCV;?>

@if(Auth::user()->role_id == 1)

<title>{{ __('MCV') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('MCV') }} | {{ __('Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('mcv.update', $mcvs->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="controllerName">{{ __('Controller') }}</label>
                <input type="text" name="controller" value="{{ $mcvs->controller }}" id="controllerName" class="form-control" aria-label="controllerName" required="true" placeholder="TestsController">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="modelName">{{ __('Model') }}</label>
                <input type="text" name="model" value="{{ $mcvs->model }}" id="modelName" class="form-control" aria-label="modelName" required="true" placeholder="Test">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="viewName">{{ __('View') }}</label>
                <input type="text" name="view" value="{{ $mcvs->view }}" id="viewName" class="form-control" aria-label="viewName" required="true" placeholder="test">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="tableName">{{ __('Table') }}</label>
                <input type="text" name="table" value="{{ $mcvs->table }}" id="tableName" class="form-control" aria-label="tableName" required="true" placeholder="create_tests_table">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusName">{{ __('Status') }}</label>
                <input type="text" name="status" value="{{ $mcvs->status }}" id="statusName" class="form-control" aria-label="statusName" placeholder="N/A default..." required>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <input type="hidden" name="updated_by" id="updatedBy" value="{{Auth::user()->id}}" class="form-control" aria-label="updatedBy" required="true" placeholder="">
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Update') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('mcv.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the SuperAdmin!
    </div>
@endif
@stop