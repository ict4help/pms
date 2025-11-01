@extends('layouts.app')

@php
use Carbon\Carbon as Carbon;
@endphp

@section('title', __('Project | Edit'))

@section('content')

@if(auth()->user()->isAdmin(App\Models\Project::class))

<x-blade-header title="Project" />

    <form enctype="multipart/form-data" method="POST" action="{{ route('project.update', $projects->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 col-md-6 mb-2">
                <label class="input-group mb-1" for="projectName">{{ __('Project Name') }}</label>
                <input type="text" name="name" value="{{ $projects->name }}" id="projectName" class="form-control" aria-label="projectName" placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label class="input-group mb-1" for="customerId">{{ __('Customer Name') }}</label>
                <select class="form-select" name="customer_id" id="customerId" aria-label="customerId" required>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            @if($customer->id == $projects->projectCustomerName['name']) selected @endif>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="assignedTo">{{ __('Assigned To') }}</label>
                <select class="form-select" name="assigned_to" id="assignedTo" aria-label="assignedTo" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            @if($user->id == $projects->projectUserAssigned['name']) selected @endif>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="billingType">{{ __('Billing Type') }}</label>
                <select class="form-select" name="billingtype" id="billingType" aria-label="billingType" required>
                    @php
                        $billingtypes = ['Fixed Rate', 'Project Hours', 'Tax Hours'];
                    @endphp
                    @foreach ($billingtypes as $billingtype)
                        <option value="{{ $billingtype }}" {{ $projects->billingtype === $billingtype ? 'selected' : '' }}>
                            {{ $billingtype }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="pvalueProject">{{ __('Project Value') }}</label>
                <input type="text" name="pvalue" value="{{ $projects->pvalue }}" id="pvalueProject" class="form-control" aria-label="pvalueProject" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="ehoursProject">{{ __('Estimated Hours') }}</label>
                <input type="text" name="ehours" value="{{ $projects->ehours }}" id="ehoursProject" class="form-control" aria-label="ehoursProject" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="startDate">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" value="{{ Carbon::parse($projects->start_date)->format('Y-m-d')}}" id="startDate" class="form-control" aria-label="startDate" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="endDate">{{ __('End Date') }}</label>
                <input type="date" name="end_date" value="{{ Carbon::parse($projects->end_date)->format('Y-m-d')}}" id="endDate" class="form-control" aria-label="endDate" required>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="stageProject">{{ __('Stage') }}</label>
                <select class="form-select" name="stage" id="stageProject" aria-label="stageProject" required>
                    @php
                        $stages = ['Not Started', 'In Progress', 'On Hold', 'Cancelled', 'Finished'];
                    @endphp
                    @foreach ($stages as $stage)
                        <option value="{{ $stage }}" {{ $projects->stage === $stage ? 'selected' : '' }}>
                            {{ $stage }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-2">
                <label class="input-group mb-1" for="projectStatus">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="projectStatus" aria-label="projectStatus" required>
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
                <textarea type="textarea" name="description" id="descriptionProject" class="form-control" aria-label="descriptionProject" placeholder="" rows="10" required>{{ $projects->description }}</textarea>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="projectTterms">{{ __('Terms / 255 char.') }}</label>
                <textarea type="textarea" name="project_terms" id="projectTterms" class="form-control" aria-label="projectTterms" placeholder="" rows="2" required>{{ $projects->project_terms }}</textarea>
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
    {{ __('Forbiden access') }}
    </div>
@endif
@stop