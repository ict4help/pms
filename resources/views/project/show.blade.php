@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Project | View'))

@section('content')

@if(auth()->user()->isUser(App\Models\Project::class))

<x-blade-header title="Project" />
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="projectName">{{ __('Project Name') }}</label>
                <input type="text" name="name" value="{{ $projects->name }}" id="projectName" class="form-control" aria-label="projectName" placeholder="" disabled>
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="customerId">{{ __('Customer Name') }}</label>
                <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" required="true" disabled>
                    <option value="{{ $projects->customer_id }}" selected>{!! $projects->projectCustomerName['name'] ?? ''!!}</option>
                    @foreach($customers as $customer) <option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" required="true" disabled>
                    <option value="{{ $projects->assigned_to }}" selected>{!! $projects->projectUserAssigned['name'] ?? ''!!}</option>
                    @foreach($users as $user) <option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="billingType">{{ __('Billing Type') }}</label>
                <select class="form-select" name="billingtype" value="{{ $projects->billingtype }}" id="billingType" aria-label="billingType" required="true" disabled>
                    <option value="Fixed Rate">{{ __('Fixed Rate') }}</option>
                    <option value="Project Hours">{{ __('Project Hours') }}</option>
                    <option value="Tax Hours">{{ __('Tax Hours') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="pvalueProject">{{ __('Project Value') }}</label>
                <input type="text" name="pvalue" value="{{ $projects->pvalue }}" id="pvalueProject" class="form-control" aria-label="pvalueProject" placeholder="" disabled>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="ehoursProject">{{ __('Estimated Hours') }}</label>
                <input type="text" name="ehours" value="{{ $projects->ehours }}" id="ehoursProject" class="form-control" aria-label="ehoursProject" placeholder="" disabled>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ Carbon::parse($projects->start_date)->format('Y-m-d')}}" id="startDate" class="form-control" aria-label="startDate" disabled>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ Carbon::parse($projects->end_date)->format('Y-m-d')}}" id="endDate" class="form-control" aria-label="endDate" disabled>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="stageProject">{{ __('Stage') }}</label>
                <select class="form-select" name="stage" value="{{ $projects->stage }}" v id="stageProject" aria-label="stageProject" required="true" disabled>
                    <option value="{{ $projects->stage }}" selected>{{ $projects->stage }}</option>
                    <option value="Not Started">{{ __('Not Started') }}</option>
                    <option value="In Progress">{{ __('In Progress') }}</option>
                    <option value="On Hold">{{ __('On Hold') }}</option>
                    <option value="Cancelled">{{ __('Cancelled') }}</option>
                    <option value="Finished">{{ __('Finished') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="projectStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="projectStatus" aria-label="projectStatus" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $projects->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="descriptionProject">{{ __('Description') }}</label>
                <textarea type="textarea" name="description" id="descriptionProject" class="form-control" aria-label="descriptionProject" placeholder="" rows="10" disabled>{{ $projects->description }}</textarea>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="projectTterms">{{ __('Terms / 255 char.') }}</label>
                <textarea type="textarea" name="project_terms" id="projectTterms" class="form-control" aria-label="projectTterms" placeholder="" rows="2" disabled>{{ $projects->project_terms }}</textarea>
            </div>

        </div>
    </div>

            <a href="{{ route('project.index') }}" class="btn btn-sm btn-danger">Cancel</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop