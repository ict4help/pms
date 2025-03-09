@extends('layouts.app')

@section('content')

<?php use App\Models\Project;?>

@if(Project::isAdmin())

<title>{{ __('Project') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('Project') }} | {{ __('Create') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('project.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="projectName">{{ __('Project Name') }}</label>
                <input type="text" name="name" id="projectName" class="form-control" aria-label="projectName" required>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="customerId">{{ __('Customer Name') }}</label>
                <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" required="true">
                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
                    @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" required="true">
                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
                    @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="billingType">{{ __('Billing Type') }}</label>
                <select class="form-select" name="billingtype" id="billingType" aria-label="billingType" required="true">
                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
                    <option value="Fixed Rate">{{ __('Fixed Rate') }}</option>
                    <option value="Project Hours">{{ __('Project Hours') }}</option>
                    <option value="Tax Hours">{{ __('Tax Hours') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="pvalueProject">{{ __('Project Value') }}</label>
                <input type="text" name="pvalue" id="pvalueProject" class="form-control" aria-label="pvalueProject" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="ehoursProject">{{ __('Estimated Hours') }}</label>
                <input type="text" name="ehours" id="ehoursProject" class="form-control" aria-label="ehoursProject" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" id="startDate" class="form-control" aria-label="startDate" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" id="endDate" class="form-control" aria-label="endDate" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="stageProject">{{ __('Stage') }}</label>
                <select class="form-select" name="stage" id="stageProject" aria-label="stageProject" required="true">
                    <option value="Not Started">{{ __('Not Started') }}</option>
                    <option value="In Progress">{{ __('In Progress') }}</option>
                    <option value="On Hold">{{ __('On Hold') }}</option>
                    <option value="Cancelled">{{ __('Cancelled') }}</option>
                    <option value="Finished">{{ __('Finished') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="taskStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="taskStatus" aria-label="taskStatus" required="true">
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 col-md-12 mb-2">
                <label class="input-group mb-1" for="descriptionProject">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptionProject" class="form-control" aria-label="descriptionProject" required rows="10"></textarea>
            </div>

            <div class="col-sm-12 col-md-12 mb-2">
                <label class="input-group mb-1" for="projectTterms">{{ __('Terms / 255 char') }}</label>
                <textarea type="textarea" name="project_terms" id="projectTterms" class="form-control" aria-label="projectTterms" required rows="2"></textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('project.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    Forbiden access on this page. Please contact the Admin!
    </div>
@endif
@stop