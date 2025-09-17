@extends('layouts.app')

@section('content')

<?php use App\Models\MCV;?>

@if(Auth::user()->role_id == 1)

<title>{{ __('MCV') }}</title>

<div class="shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('MCV') }} | {{ __('Create') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('mcv.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="controllerName">{{ __('Controller') }}</label>
                <input type="text" name="controller" id="controllerName" class="form-control" aria-label="controllerName" required="true" placeholder="TestsController">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="modelName">{{ __('Model') }}</label>
                <input type="text" name="model" id="modelName" class="form-control" aria-label="modelName" autocomplete="modulename" autofocus pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/^(.)/, c => c.toUpperCase())" required placeholder="One word - PascalCase, no numbers or special characters">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="viewName">{{ __('View') }}</label>
                <input type="text" name="view" id="viewName" class="form-control" aria-label="viewName" required="true" placeholder="test">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="tableName">{{ __('Table') }}</label>
                <input type="text" name="table" id="tableName" class="form-control" aria-label="tableName" required="true" placeholder="create_tests_table">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <input type="hidden" name="created_by" id="createdBy" value="{{Auth::user()->id}}" class="form-control" aria-label="createdBy" required="true" placeholder="">
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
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

@section('javascript')

<script>
    ['modelName'].forEach(function(id) {
        document.getElementById(id).addEventListener('keypress', function(e) {
            if (e.key === ' ') {
                e.preventDefault();
            }
        });
    });
</script>

@endsection