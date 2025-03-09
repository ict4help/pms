@extends('layouts.app')

@section('content')

<?php use App\Models\MCV;?>

@if(MCV::isAdmin() OR Auth::user()->role_id == 1)

<title>{{ __('MCV') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('MCV') }} | {{ __('View') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="controllerName">{{ __('Controller') }}</label>
                <input type="text" name="controller" value="{{ $mcvs->controller }}" id="controllerName" class="form-control" aria-label="controllerName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="modelName">{{ __('Model') }}</label>
                <input type="text" name="model" value="{{ $mcvs->model }}" id="modelName" class="form-control" aria-label="modelName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="viewName">{{ __('View') }}</label>
                <input type="text" name="view" value="{{ $mcvs->view }}" id="viewName" class="form-control" aria-label="viewName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="tableName">{{ __('Table') }}</label>
                <input type="text" name="table" value="{{ $mcvs->table }}" id="tableName" class="form-control" aria-label="tableName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusName">{{ __('Status') }}</label>
                <input type="text" name="status" value="{{ $mcvs->status }}" id="statusName" class="form-control" aria-label="statusName" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <input type="hidden" name="updated_by" id="updatedBy" value="{{Auth::user()->id}}" class="form-control" aria-label="updatedBy" disabled>
            </div>

        </div>
    </div>

            <a href="{{ route('mcv.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop